<?php

namespace App\Http\Controllers\Backend;

use App\Models\Sale;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SaleReturn;

class DueController extends Controller
{
    public function dueSale(){
        $sales = Sale::with(['customer', 'warehouse'])
        ->select('id', 'customer_id', 'warehouse_id', 'due_amount')
        ->where('due_amount', '>', 0)
        ->get();

        return view('admin.backend.due.sale_due', compact('sales'));
    }

    public function dueReturnSale(){
        $salesReturn = SaleReturn::with(['customer', 'warehouse'])
        ->select('id', 'customer_id', 'warehouse_id', 'due_amount')
        ->where('due_amount', '>', 0)
        ->get();

        return view('admin.backend.due.sale_return_due', compact('salesReturn'));
    }
}
