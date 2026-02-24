<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transfer;
use App\Models\TransferItem;
use App\Models\WareHouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function allTransfer()
    {
        $transfers = Transfer::with('transferItems.product')->latest()->get();

        return view('admin.backend.transfer.all_transfer', compact('transfers'));
    }

    public function addTransfer()
    {
        $warehouses = WareHouse::all();

        return view('admin.backend.transfer.add_transfer', compact('warehouses'));
    }

    public function storeTransfer(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
        ]);

        try {

            DB::beginTransaction();

            $transfer = Transfer::create([
                'date' => $request->date,
                'from_warehouse_id' => $request->from_warehouse_id,
                'to_warehouse_id' => $request->to_warehouse_id,
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping ?? 0,
                'status' => $request->status,
                'note' => $request->note,
                'grand_total' => 0,
            ]);

            // / Store Purchase Items & Update Stock

            foreach ($request->products as $productData) {
                $product = Product::findOrFail($productData['id']);
                $netUnitCost = $product->price;
                $quantity = $productData['quantity'];
                $discount = $productData['discount'];

                $subtotal = ($netUnitCost * $quantity) - ($discount ?? 0);

                TransferItem::create([
                    'transfer_id' => $transfer->id,
                    'product_id' => $productData['id'],
                    'net_unit_cost' => $netUnitCost,
                    'stock' => $product->product_qty,
                    'quantity' => $quantity,
                    'discount' => $discount ?? 0,
                    'sub_total' => $subtotal,
                ]);

                // Decrement stock form 'from_warehouse'

                Product::where('id', $productData['id'])
                    ->where('warehouse_id', $request->from_warehouse_id)
                    ->decrement('product_qty', $quantity);

                // Check if the product exists in to_warehouse
                $existingProduct = Product::where('name', $product->name)
                    ->where('brand_id', $product->brand_id)
                    ->where('warehouse_id', $request->to_warehouse_id)
                    ->first();

                if ($existingProduct) {
                    $existingProduct->increment('product_qty', $quantity);
                } else {
                    // if not exists then create new product without code
                    Product::create([
                        'name' => $product->name,
                        'brand_id' => $product->brand_id,
                        'warehouse_id' => $request->to_warehouse_id,
                        'price' => $product->price,
                        'product_qty' => $quantity,
                        'status' => 1, // Assuing active status

                    ]);
                }
            }

            DB::commit();

            $notification = [
                'message' => 'Transfer done Successfully',
                'alert-type' => 'success',
            ];

            return redirect()->route('transfer.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function editTransfer(Transfer $transfer)
    {
        $transfer->load('transferItems.product', 'fromWarehouse', 'toWarehouse');
        $warehouses = WareHouse::all();

        return view('admin.backend.transfer.edit_transfer', compact('transfer', 'warehouses'));
    }

    public function updateTransfer(Request $request, Transfer $transfer)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
        ]);

        DB::beginTransaction();

        try {
            // 1️⃣ Restore previous stock
            $oldTransferItems = TransferItem::where('transfer_id', $transfer->id)->get();

            foreach ($oldTransferItems as $oldItem) {
                Product::where('id', $oldItem->product_id)
                    ->where('warehouse_id', $transfer->from_warehouse_id)
                    ->increment('product_qty', $oldItem->quantity);
               

               $fromProduct = Product::where('id', $oldItem->product_id)
                    ->where('warehouse_id', $transfer->from_warehouse_id)
                    ->firstOrFail();

                $existingProduct = Product::where('name', $fromProduct->name)
                    ->where('brand_id', $fromProduct->brand_id)
                    ->where('warehouse_id', $transfer->to_warehouse_id)
                    ->first();
                $existingProduct->decrement('product_qty', $oldItem->quantity);
            }

            // 2️⃣ Delete old transfer items
            TransferItem::where('transfer_id', $transfer->id)->delete();

            // 3️⃣ Update transfer header
            $transfer->update([
                'date' => $request->date,
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping ?? 0,
                'status' => $request->status,
                'note' => $request->note,
                'grand_total' => $request->grand_total,
            ]);

            // 4️⃣ Add new transfer items and update stock
            foreach ($request->products as $productId => $productData) {
                $product = Product::where('id', $productId)
                    ->where('warehouse_id', $transfer->from_warehouse_id)
                    ->first();

                if (! $product) {
                    throw new \Exception('Product id not found');
                }

                TransferItem::create([
                    'transfer_id' => $transfer->id,
                    'product_id' => $productId,
                    'net_unit_cost' => $product->price ?? 0,
                    'stock' => $product->product_qty,
                    'quantity' => $productData['quantity'],
                    'discount' => $productData['discount'] ?? 0,
                    'sub_total' => $productData['subtotal'] ?? 0,
                ]);

                $product->decrement('product_qty', $productData['quantity']);

                $fromProduct = Product::where('id', $productId)
                    ->where('warehouse_id', $transfer->from_warehouse_id)
                    ->firstOrFail();

                $existingProduct = Product::where('name', $fromProduct->name)
                    ->where('brand_id', $fromProduct->brand_id)
                    ->where('warehouse_id', $transfer->to_warehouse_id)
                    ->first();
                $existingProduct->increment('product_qty', $productData['quantity']);
            }

            DB::commit();

            return redirect()->route('transfer.all')->with([
                'message' => 'Transfer Updated Successfully',
                'alert-type' => 'success',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function deleteTransfer(Transfer $transfer)
    {

        try {
            DB::beginTransaction();
            $transferItems = TransferItem::where('transfer_id', $transfer->id)->get();

            foreach ($transferItems as $item) {              

                $product = Product::where('id', $item->product_id)
                    ->where('warehouse_id', $transfer->from_warehouse_id)
                    ->first();
                $product->increment('product_qty', $item->quantity);

                $fromProduct = Product::where('id', $item->product_id)
                    ->where('warehouse_id', $transfer->from_warehouse_id)
                    ->firstOrFail();

                $existingProduct = Product::where('name', $fromProduct->name)
                    ->where('brand_id', $fromProduct->brand_id)
                    ->where('warehouse_id', $transfer->to_warehouse_id)
                    ->first();
                    
                $existingProduct->decrement('product_qty', $item->quantity);
            }
            TransferItem::where('transfer_id', $transfer->id)->delete();
            $transfer->delete();
            DB::commit();

            $notification = array(
                'message' => 'Transfer Deleted Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('transfer.all')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function detailTransfer(Transfer $transfer)
    {
        $transfer->load('transferItems.product', 'fromWarehouse', 'toWarehouse');
        return view('admin.backend.transfer.detail_transfer', compact('transfer'));   
    
   }
}
