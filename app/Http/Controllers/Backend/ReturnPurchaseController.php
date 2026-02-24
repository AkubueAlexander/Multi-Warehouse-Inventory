<?php

namespace App\Http\Controllers\Backend;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\WareHouse;
use Illuminate\Http\Request;
use App\Models\ReturnPurchase;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ReturnPurchaseItem;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ReturnPurchaseController extends Controller
{
    public function allReturnPurchase()
    {
        $returnPurchases = ReturnPurchase::latest()->get();

        return view('admin.backend.return-purchase.all_return_purchase', compact('returnPurchases'));
    }

    public function addReturnPurchase()
    {
        $warehouses = WareHouse::all();
        $suppliers = Supplier::all();

        return view('admin.backend.return-purchase.add_return_purchase', compact('warehouses', 'suppliers'));
    }


    public function storeReturnPurchase(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
            'supplier_id' => 'required',
        ]);

        try {

            DB::beginTransaction();

            $grandTotal = 0;

            $returnPurchase = ReturnPurchase::create([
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

                ReturnPurchaseItem::create([
                    'return_purchase_id' => $returnPurchase->id,
                    'product_id' => $productData['id'],
                    'net_unit_cost' => $netUnitCost,
                    'stock' => $product->product_qty + $productData['quantity'],
                    'quantity' => $productData['quantity'],
                    'discount' => $productData['discount'] ?? 0,
                    'sub_total' => $subtotal,
                ]);
                $product->decrement('product_qty', $productData['quantity']);
            }
            $returnPurchase->update(['grand_total' => $grandTotal + $request->shipping - $request->discount]);

            DB::commit();

            $notification = array(
                'message' => 'Return Purchase Stored Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('return.purchase.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function detailReturnPurchase(ReturnPurchase $returnPurchase)
    {
        $returnPurchase->load('returnPurchaseItems.product', 'supplier', 'warehouse');
        return view('admin.backend.return-purchase.detail_return_purchase', compact('returnPurchase'));
    }

     public function invoiceReturnPurchase(ReturnPurchase $returnPurchase)
    {
        $returnPurchase->load('returnPurchaseItems.product', 'supplier', 'warehouse');
        $pdf = Pdf::loadView('admin.backend.return-purchase.return_invoice_pdf', compact('returnPurchase'));
        return $pdf->download('invoice_purchase_' . $returnPurchase->id . '.pdf');
    }

    public function editReturnPurchase(ReturnPurchase $returnPurchase)
    {
        $warehouses = WareHouse::all();
        $suppliers = Supplier::all();
        $returnPurchase->load('returnPurchaseItems.product');

        return view('admin.backend.return-purchase.edit_return_purchase', compact('returnPurchase', 'warehouses', 'suppliers'));
    }

    public function updateReturnPurchase(Request $request, ReturnPurchase $returnPurchase)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
            'supplier_id' => 'required',
        ]);


        DB::beginTransaction();

        try {
            $returnPurchase->update([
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
            $oldReturnPurchaseItems = $returnPurchase->returnPurchaseItems;

            foreach ($oldReturnPurchaseItems as $item) {
                $product = Product::findOrFail($item->product_id);
                if ($product) {
                    //Revert stock
                    $product->increment('product_qty', $item->quantity);
                }
            }
            ReturnPurchaseItem::where('return_purchase_id', $returnPurchase->id)->delete();

            foreach ($request->products as $product_id => $productData) {
                ReturnPurchaseItem::create([
                    'return_purchase_id' => $returnPurchase->id,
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
                    $product->decrement('product_qty', $productData['quantity']);
                }
            }
            DB::commit();

            $notification = array(
                'message' => 'Return Purchase Updated Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('return.purchase.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }



    public function deleteReturnPurchase(ReturnPurchase $returnPurchase)
    {

        try {
            DB::beginTransaction();
            $returnPurchaseItems = ReturnPurchaseItem::where('return_purchase_id', $returnPurchase->id)->get();

            foreach ($returnPurchaseItems as $item) {
                $product = Product::findOrFail($item->product_id);
                if ($product) {
                    $product->increment('product_qty', $item->quantity);
                }
            }
            ReturnPurchaseItem::where('return_purchase_id', $returnPurchase->id)->delete();
            $returnPurchase->delete();
            DB::commit();

            $notification = array(
                'message' => 'Return Purchase Deleted Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('return.purchase.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
