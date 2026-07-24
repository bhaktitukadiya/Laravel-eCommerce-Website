<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:product.create')
            ->only('create');
    }

    public function create()
    {
        if(auth()->user()->cannot('product.create'))
        {
            abort(403);
        }

        return view('admin.product.create');
    }
}
