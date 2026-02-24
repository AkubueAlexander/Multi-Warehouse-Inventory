<?php

namespace App\Http\Controllers\Backend;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SaleItem;
use App\Models\WareHouse;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class SaleController extends Controller
{
    public function allSale()
    {
        $sales = Sale::latest()->get();
        return view('admin.backend.sale.all_sale', compact('sales'));
    }

     public function addSale()
    {
        $warehouses = WareHouse::all();
        $customers = Customer::all();

        return view('admin.backend.sale.add_sale', compact('warehouses', 'customers'));
    }

    public function storeSale(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
            'customer_id' => 'required',
        ]);

        try {

            DB::beginTransaction();

            $grandTotal = 0;

            $sale = Sale::create([
                'date' => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'customer_id' => $request->customer_id,
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping ?? 0,
                'status' => $request->status,
                'note' => $request->note,
                'grand_total' => 0,
                'paid_amount' => $request->paid_amount,
                'due_amount' => $request->due_amount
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

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $productData['id'],
                    'net_unit_cost' => $netUnitCost,
                    'stock' => $product->product_qty + $productData['quantity'],
                    'quantity' => $productData['quantity'],
                    'discount' => $productData['discount'] ?? 0,
                    'sub_total' => $subtotal,
                ]);
                $product->decrement('product_qty', $productData['quantity']);
            }
            $sale->update(['grand_total' => $grandTotal + $request->shipping - $request->discount]);

            DB::commit();

            $notification = array(
                'message' => 'Sale Stored Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('sale.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function editSale(Sale $sale)
    {
        $warehouses = WareHouse::all();
        $customers = Customer::all();
        $sale->load('saleItems.product');

        return view('admin.backend.sale.edit_sale', compact('sale', 'warehouses', 'customers'));
    }

    public function updateSale(Request $request, Sale $sale)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
            'customer_id' => 'required',
        ]);


        DB::beginTransaction();

        try {
            $sale->update([
                'date' => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'customer_id' => $request->customer_id,
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping ?? 0,
                'status' => $request->status,
                'note' => $request->note,
                'grand_total' => $request->grand_total,
                'paid_amount' => $request->paid_amount,
                'due_amount' => $request->due_amount,
                'full_paid' => $request->full_paid
            ]);

            // Get old purchase items
            $oldsaleItems = $sale->saleItems;

            foreach ($oldsaleItems as $item) {
                $product = Product::findOrFail($item->product_id);
                if ($product) {
                    //Revert stock
                    $product->increment('product_qty', $item->quantity);
                }
            }
            SaleItem::where('sale_id', $sale->id)->delete();

            foreach ($request->products as $product_id => $productData) {
                SaleItem::create([
                    'sale_id' => $sale->id,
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
                'message' => 'Sale Updated Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('sale.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteSale(Sale $sale)
    {

        try {
            DB::beginTransaction();
            $saleItems = SaleItem::where('sale_id', $sale->id)->get();

            foreach ($saleItems as $item) {
                $product = Product::findOrFail($item->product_id);
                if ($product) {
                    $product->increment('product_qty', $item->quantity);
                }
            }
            SaleItem::where('sale_id', $sale->id)->delete();
            $sale->delete();
            DB::commit();

            $notification = array(
                'message' => 'Sale Deleted Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('sale.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function detailSale(Sale $sale)
    {
        $sale->load('saleItems.product', 'customer', 'warehouse');
        return view('admin.backend.sale.detail_sale', compact('sale'));
    }

    public function invoiceSale(Sale $sale)
    {
        $sale->load('saleItems.product', 'customer', 'warehouse');
        $pdf = Pdf::loadView('admin.backend.sale.invoice_pdf', compact('sale'));
        return $pdf->download('invoice_sale_' . $sale->id . '.pdf');
    }
}
