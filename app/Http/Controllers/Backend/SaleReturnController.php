<?php

namespace App\Http\Controllers\Backend;

use App\Models\Product;
use App\Models\Customer;
use App\Models\WareHouse;
use App\Models\SaleReturn;
use Illuminate\Http\Request;
use App\Models\SaleReturnItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class SaleReturnController extends Controller
{
    public function allSaleReturn()
    {
        $saleReturns = SaleReturn::latest()->get();
        return view('admin.backend.sale-return.all_sale_return', compact('saleReturns'));
    }

    public function addSaleReturn()
    {
        $warehouses = WareHouse::all();
        $customers = Customer::all();

        return view('admin.backend.sale-return.add_sale_return', compact('warehouses', 'customers'));
    }


    public function storeSaleReturn(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
            'customer_id' => 'required',
        ]);

        try {

            DB::beginTransaction();

            $grandTotal = 0;

            $saleReturn = SaleReturn::create([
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

                SaleReturnItem::create([
                    'sale_return_id' => $saleReturn->id,
                    'product_id' => $productData['id'],
                    'net_unit_cost' => $netUnitCost,
                    'stock' => $product->product_qty + $productData['quantity'],
                    'quantity' => $productData['quantity'],
                    'discount' => $productData['discount'] ?? 0,
                    'sub_total' => $subtotal,
                ]);
                $product->increment('product_qty', $productData['quantity']);
            }
            $saleReturn->update(['grand_total' => $grandTotal + $request->shipping - $request->discount]);

            DB::commit();

            $notification = array(
                'message' => 'Sale Return Stored Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('sale.return.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function editSaleReturn(SaleReturn $saleReturn)
    {
        $warehouses = WareHouse::all();
        $customers = Customer::all();
        $saleReturn->load('saleReturnItems.product');

        return view('admin.backend.sale-return.edit_sale_return', compact('saleReturn', 'warehouses', 'customers'));
    }


    public function updateSaleReturn(Request $request, SaleReturn $saleReturn)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
            'customer_id' => 'required',
        ]);


        DB::beginTransaction();

        try {
            $saleReturn->update([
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
            $oldsaleReturnItems = $saleReturn->saleReturnItems;

            foreach ($oldsaleReturnItems as $item) {
                $product = Product::findOrFail($item->product_id);
                if ($product) {
                    //Revert stock
                    $product->decrement('product_qty', $item->quantity);
                }
            }
            SaleReturnItem::where('sale_return_id', $saleReturn->id)->delete();

            foreach ($request->products as $product_id => $productData) {
                SaleReturnItem::create([
                    'sale_return_id' => $saleReturn->id,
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
                'message' => 'Sale Return Updated Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('sale.return.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function detailSaleReturn(SaleReturn $saleReturn)
    {
        $saleReturn->load('saleReturnItems.product', 'customer', 'warehouse');
        return view('admin.backend.sale-return.detail_sale_return', compact('saleReturn'));
    }

    public function deleteSaleReturn(SaleReturn $saleReturn)
    {

        try {
            DB::beginTransaction();
            $saleReturnItems = SaleReturnItem::where('sale_return_id', $saleReturn->id)->get();

            foreach ($saleReturnItems as $item) {
                $product = Product::findOrFail($item->product_id);
                if ($product) {
                    $product->decrement('product_qty', $item->quantity);
                }
            }
            SaleReturnItem::where('sale_return_id', $saleReturn->id)->delete();
            $saleReturn->delete();
            DB::commit();

            $notification = array(
                'message' => 'Sale Return Deleted Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('sale.return.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function invoiceSaleReturn(SaleReturn $saleReturn)
    {
        $saleReturn->load('saleReturnItems.product', 'customer', 'warehouse');
        $pdf = Pdf::loadView('admin.backend.sale-return.invoice_pdf', compact('saleReturn'));
        return $pdf->download('invoice_sale_return_' . $saleReturn->id . '.pdf');
    }

}
