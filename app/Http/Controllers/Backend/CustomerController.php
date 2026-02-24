<?php

namespace App\Http\Controllers\Backend;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    public function allCustomer()
    {
        $customers = Customer::latest()->get();
        return view('admin.backend.customer.all_customer', compact('customers'));
    }

    public function addCustomer()
    {
        return view('admin.backend.customer.add_customer');
    }

    public function storeCustomer(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:suppliers,email',
            'phone' => 'required',
            'address' => 'required'

        ]);

        $customer = new Customer();
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->address = $request->address;



        $customer->save();

        $notification = array(
            'message' => 'Customer Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('customer.all')->with($notification);
    }

     public function editCustomer(Customer $customer)
    {
        return view('admin.backend.customer.edit_customer', compact('customer'));
    }

    public function updateCustomer(Request $request)
    {
        $customer = Customer::findOrFail($request->id);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email,' . $customer->id,
            'phone' => 'required',
            'address' => 'required'
        ]);

        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->address = $request->address;

        $customer->save();

        $notification = array(
            'message' => 'Customer Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }


     public function deleteCustomer(Request $request)
    {
        $customer = Customer::findOrFail($request->id);

        $customer->delete();

        $notification = array(
            'message' => 'Customer Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('customer.all')->with($notification);
    }
}
