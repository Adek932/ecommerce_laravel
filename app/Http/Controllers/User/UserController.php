<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class UserController extends Controller
{
    public function imdex()
    {
        $product = Product::all();

        return view('pages.user.index', compact('products'));
    }
}
