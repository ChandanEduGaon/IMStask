<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    //
    public function home()
    {
        $user = Auth::user();

        return view("home", ['user' => $user]);
    }
    public function login()
    {
        return view("login");
    }
    public function register()
    {
        return view("register");
    }
    public function product_cat()
    {
        return view("product_category");
    }
    public function product_list()
    {

        $category = ProductCategory::get();

        return view("product_list", ['categories' => $category]);
    }
}
