<?php

namespace App\Http\Controllers\Backend;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\SaleReturn;
use Illuminate\Http\Request;
use App\Models\ReturnPurchase;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function allReport(){
        $purchases = Purchase::with(['purchaseItems.product', 'supplier','warehouse' ])->latest()->get();
        return view('admin.backend.report.all_report', compact('purchases'));
    }

    public function filterPurchase(Request $request){

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $query = Purchase::with(['purchaseItems.product','supplier','warehouse']);

        if ($startDate && $endDate ) {
            $startDate = Carbon::parse($startDate)->startOfDay();
            $endDate = Carbon::parse($endDate)->endOfDay();
            $query->whereBetween('date',[$startDate,$endDate]);
        }

        $purchases = $query->get();
        return response()->json(['purchases' => $purchases]);

    }

    public function purchaseReturnReport(){
        $returnPurchases = ReturnPurchase::with(['returnPurchaseItems.product','supplier','warehouse'])->get();
        return view('admin.backend.report.purchase_return_report',compact('returnPurchases')); 
    }


    public function saleReport(){
        $saleReports = Sale::with(['saleItems.product','customer','warehouse'])->get();
        return view('admin.backend.report.sale_report',compact('saleReports')); 
    }
    // End Method 

     public function filterSale(Request $request){

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $query = Sale::with(['saleItems.product','customer','warehouse']);

        if ($startDate && $endDate ) {
            $startDate = Carbon::parse($startDate)->startOfDay();
            $endDate = Carbon::parse($endDate)->endOfDay();
            $query->whereBetween('date',[$startDate,$endDate]);
        }

        $sales = $query->get();
        return response()->json(['sales' => $sales]);

    }
     // End Method 

     public function saleReturnReport(){
        $returnSales = SaleReturn::with(['saleReturnItems.product','customer','warehouse'])->get();
        return view('admin.backend.report.sales_return_report',compact('returnSales')); 
    }

    public function productStockReport(){
        $products = Product::with(['category','warehouse'])->get();
        return view('admin.backend.report.stock_report',compact('products'));

    }
}
