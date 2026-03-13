<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Item;

class AjaxController extends Controller
{
    public function index()
    {
       return view('ajax');
    }

    public function create(Request $request)
    {
        $item = new Item;
        $item->item = $request->text;
        $item->save();
        return 'Done';
    }


}
