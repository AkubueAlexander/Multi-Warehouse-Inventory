<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\WareHouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function allWarehouse()
    {
        $warehouses = WareHouse::latest()->get();
        return view('admin.backend.warehouse.all_warehouse', compact('warehouses'));
    }

    public function addWarehouse()
    {
        return view('admin.backend.warehouse.add_warehouse');
    }

    public function storeWarehouse(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:ware_houses,email',
            'phone' => 'required',
            'city' => 'required'

        ]);

        $warehouse = new WareHouse();
        $warehouse->name = $request->name;
        $warehouse->email = $request->email;
        $warehouse->phone = $request->phone;
        $warehouse->city = $request->city;



        $warehouse->save();

        $notification = array(
            'message' => 'Warehouse Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('warehouse.all')->with($notification);
    }

    public function editWarehouse(WareHouse $warehouse)
    {
        return view('admin.backend.warehouse.edit_warehouse', compact('warehouse'));
    }

    public function updateWarehouse(Request $request)
    {
        $warehouse = WareHouse::findOrFail($request->id);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:ware_houses,email,' . $warehouse->id,
            'phone' => 'required',
            'city' => 'required'
        ]);

        $warehouse->name = $request->name;
        $warehouse->email = $request->email;
        $warehouse->phone = $request->phone;
        $warehouse->city = $request->city;

        $warehouse->save();

        $notification = array(
            'message' => 'Warehouse Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function deleteWarehouse(Request $request)
    {
        $warehouse = WareHouse::findOrFail($request->id);

        $warehouse->delete();

        $notification = array(
            'message' => 'Brand Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('warehouse.all')->with($notification);
    }
}
