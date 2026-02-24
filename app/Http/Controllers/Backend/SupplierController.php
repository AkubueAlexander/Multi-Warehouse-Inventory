<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function allSupplier()
    {
        $suppliers = Supplier::latest()->get();
        return view('admin.backend.supplier.all_supplier', compact('suppliers'));
    }

    public function addSupplier()
    {
        return view('admin.backend.supplier.add_supplier');
    }

    public function storeSupplier(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:suppliers,email',
            'phone' => 'required',
            'address' => 'required'

        ]);

        $supplier = new Supplier();
        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->phone = $request->phone;
        $supplier->address = $request->address;



        $supplier->save();

        $notification = array(
            'message' => 'Supplier Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('supplier.all')->with($notification);
    }

     public function editSupplier(Supplier $supplier)
    {
        return view('admin.backend.supplier.edit_supplier', compact('supplier'));
    }

    public function updateSupplier(Request $request)
    {
        $supplier = Supplier::findOrFail($request->id);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email,' . $supplier->id,
            'phone' => 'required',
            'address' => 'required'
        ]);

        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->phone = $request->phone;
        $supplier->address = $request->address;

        $supplier->save();

        $notification = array(
            'message' => 'Supplier Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function deleteSupplier(Request $request)
    {
        $supplier = Supplier::findOrFail($request->id);

        $supplier->delete();

        $notification = array(
            'message' => 'Supplier Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('supplier.all')->with($notification);
    }
}
