<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use App\Models\Sale;
use App\Models\saleDetail;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $sale = [];
            $salesDetail = [];
        } else {
            $sale = Sale::find($id);
            $salesDetail = saleDetail::where('sale_id', $id)->get();
        }

        $item = MasterItem::all();
        $data['item'] = $item;
        $data['method'] = $method;
        $data['sale'] = $sale;
        $data['salesDetail'] = $salesDetail;
        return view('sales.form.index', $data);
    }
}
