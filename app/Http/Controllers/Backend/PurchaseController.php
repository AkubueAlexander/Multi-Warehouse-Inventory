<?php

namespace App\Http\Controllers\Backend;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\WareHouse;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseController extends Controller
{
    public function allPurchase()
    {
        $purchases = Purchase::latest()->get();

        return view('admin.backend.purchase.all_purchase', compact('purchases'));
    }

    public function addPurchase()
    {
        $warehouses = WareHouse::all();
        $suppliers = Supplier::all();

        return view('admin.backend.purchase.add_purchase', compact('warehouses', 'suppliers'));
    }

    public function purchaseProductSearch(Request $request)
    {
        $query = $request->input('query');
        $warehouse_id = $request->input('warehouse_id');

        $products = Product::where(function ($q) use ($query) {
            $q->where('name', 'LIKE', "%{$query}%")
                ->orwhere('code', 'LIKE', "%{$query}%");
        })->when($warehouse_id, function ($q) use ($warehouse_id) {
            $q->where('warehouse_id', $warehouse_id);
        })->select('id', 'name', 'code', 'price', 'product_qty')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    public function storePurchase(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
            'supplier_id' => 'required',
        ]);

        try {

            DB::beginTransaction();

            $grandTotal = 0;

            $purchase = Purchase::create([
                'date' => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'supplier_id' => $request->supplier_id,
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping ?? 0,
                'status' => $request->status,
                'note' => $request->note,
                'grand_total' => 0,
            ]);

            /// Store Purchase Items & Update Stock 

            foreach ($request->products as $productData) {
                $product = Product::findOrFail($productData['id']);
                $netUnitCost = $productData['net_unit_cost'] ?? $product->price;

                if ($netUnitCost === null) {
                    throw new \Exception("Net Unit cost is missing for the product id" . $productData['id']);
                }

                $subtotal = ($netUnitCost * $productData['quantity']) - ($productData['discount'] ?? 0);
                $grandTotal += $subtotal;

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $productData['id'],
                    'net_unit_cost' => $netUnitCost,
                    'stock' => $product->product_qty + $productData['quantity'],
                    'quantity' => $productData['quantity'],
                    'discount' => $productData['discount'] ?? 0,
                    'sub_total' => $subtotal,
                ]);
                $product->increment('product_qty', $productData['quantity']);
            }
            $purchase->update(['grand_total' => $grandTotal + $request->shipping - $request->discount]);

            DB::commit();

            $notification = array(
                'message' => 'Purchase Stored Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('purchase.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function editPurchase(Purchase $purchase)
    {
        $warehouses = WareHouse::all();
        $suppliers = Supplier::all();
        $purchase->load('purchaseItems.product');

        return view('admin.backend.purchase.edit_purchase', compact('purchase', 'warehouses', 'suppliers'));
    }



    public function updatePurchase(Request $request, Purchase $purchase)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
            'supplier_id' => 'required',
        ]);


        DB::beginTransaction();

        try {
            $purchase->update([
                'date' => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'supplier_id' => $request->supplier_id,
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping ?? 0,
                'status' => $request->status,
                'note' => $request->note,
                'grand_total' => $request->grand_total,
            ]);

            //Get old purchase items
            $oldPurchaseItems = $purchase->purchaseItems;

            foreach ($oldPurchaseItems as $item) {
                $product = Product::findOrFail($item->product_id);
                if ($product) {
                    //Revert stock
                    $product->decrement('product_qty', $item->quantity);
                }
            }
            PurchaseItem::where('purchase_id', $purchase->id)->delete();

            foreach ($request->products as $product_id => $productData) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product_id,
                    'net_unit_cost' => $productData['net_unit_cost'],
                    'stock' => $productData['stock'],
                    'quantity' => $productData['quantity'],
                    'discount' => $productData['discount'] ?? 0,
                    'sub_total' => $productData['sub_total'],
                ]);
                $product = Product::findOrFail($product_id);
                if ($product) {
                    //Update stock
                    $product->increment('product_qty', $productData['quantity']);
                }
            }
            DB::commit();

            $notification = array(
                'message' => 'Purchase Updated Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('purchase.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function detailPurchase(Purchase $purchase)
    {
        $purchase->load('purchaseItems.product', 'supplier', 'warehouse');
        return view('admin.backend.purchase.detail_purchase', compact('purchase'));
    }

    public function invoicePurchase(Purchase $purchase)
    {
        $purchase->load('purchaseItems.product', 'supplier', 'warehouse');
        $pdf = Pdf::loadView('admin.backend.purchase.invoice_pdf', compact('purchase'));
        return $pdf->download('invoice_purchase_' . $purchase->id . '.pdf');
    }

    public function deletePurchase(Purchase $purchase)
    {

        try {
            DB::beginTransaction();
            $purchaseItems = PurchaseItem::where('purchase_id', $purchase->id)->get();

            foreach ($purchaseItems as $item) {
                $product = Product::findOrFail($item->product_id);
                if ($product) {
                    $product->decrement('product_qty', $item->quantity);
                }
            }
            PurchaseItem::where('purchase_id', $purchase->id)->delete();
            $purchase->delete();
            DB::commit();

            $notification = array(
                'message' => 'Purchase Deleted Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('purchase.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
