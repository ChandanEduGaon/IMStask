<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //
    public function category_create(Request $req)
    {

        $validated = $req->validate([
            'name' => 'required',
        ]);

        if ($validated) {
            $data = ProductCategory::create(['cat_name' => $validated['name']]);
            if ($data->exists) {
                return response()->json(["msg" => "success", "status" => true]);
            } else {
                return response()->json(["msg" => "failed", "status" => false]);
            }
        } else {
            return response()->json(["msg" => "All feilds are required"]);
        }
    }



    public function category_list(Request $req)
    {
        $page = $req->query('page');

        $offset = $page * 5;

        $list = ProductCategory::offset($offset)->limit(5)->get();

        if ($list->count()) {
            return response()->json(["msg" => "success", "status" => true, "data" => $list]);
        } else {
            return response()->json(["msg" => "failed", "status" => false, "data" => []]);
        }
    }

    public function category_delete(Request $req)
    {
        $id = $req->query('id');


        $data = ProductCategory::find($id);

        if ($data->delete()) {
            return response()->json(["msg" => "success", "status" => true,]);
        } else {
            return response()->json(["msg" => "failed", "status" => false,]);
        }
    }


    public function category_get(Request $req)
    {
        $id = $req->query('id');


        $data = ProductCategory::find($id);

        if ($data) {
            return response()->json(["msg" => "success", "status" => true, "data" => $data]);
        } else {
            return response()->json(["msg" => "failed", "status" => false, "data" => []]);
        }
    }



    public function category_update(Request $req)
    {

        $id = $req->input('id');
        $name = $req->input('name');


        $data = ProductCategory::find($id);

        if ($data) {
            $data->cat_name = $name;
            $data->save();
            return response()->json(["msg" => "success", "status" => true, "data" => $data]);
        } else {
            return response()->json(["msg" => "failed", "status" => false, "data" => []]);
        }
    }



    public function product_create(Request $req)
    {

        $validated = $req->validate([
            'name' => 'required',
            'category' => 'required',
            'image' => 'required',
            'stock' => 'required|min:1',
            'price' => 'required',
        ]);

        if ($validated) {
            $path = $req->file('image')->store('uploads', 'public');

            $data = Products::create([
                "product_name" => $validated['name'],
                "category_id" => $validated['category'],
                "product_image" => $path,
                "product_stock" => $validated['stock'],
                "product_price" => $validated['price']
            ]);

            if ($data->exists) {
                return response()->json(["msg" => "success", "status" => true]);
            } else {
                return response()->json(["msg" => "failed", "status" => false]);
            }
        } else {

            return response()->json(["msg" => "failed", "status" => false]);
        }
    }

    public function product_list_data(Request $req)
    {
        $page = $req->query('page');

        $offset = $page * 5;

        $query = DB::table('products')
            ->join('product_categories', 'product_categories.id', '=', 'products.category_id')
            ->select('products.*', 'product_categories.cat_name')->offset($offset)
            ->limit(5);

        if ($req->query('name')) {
            $query->where('products.product_name', 'LIKE', '%' . $req->query('name') . '%');
        }
        if ($req->query('price')) {
            $query->where('product_price', ">" , $req->query('price'));
        }

        $list = $query->get();


        if ($list->count()) {
            return response()->json(["msg" => "success", "status" => true, "data" => $list]);
        } else {
            return response()->json(["msg" => "failed", "status" => false, "data" => []]);
        }
    }

    public function product_get(Request $req)
    {
        $id = $req->query('id');


        $data = Products::find($id);



        if ($data) {
            return response()->json(["msg" => "success", "status" => true, "data" => $data]);
        } else {
            return response()->json(["msg" => "failed", "status" => false, "data" => []]);
        }
    }

    public function product_update(Request $req)
    {


        $id = $req->input('id');
        $name = $req->input('name');
        $category = $req->input('category');
        $stock = $req->input('stock');
        $price = $req->input('price');




        $data = Products::find($id);

        if ($data) {
            $data->product_name = $name;
            $data->category_id = $category;
            if ($req->file('image')) {
                $path = $req->file('image')->store('uploads', 'public');
                $data->product_image = $path;
            }
            $data->product_stock = $stock;
            $data->product_price = $price;
            $data->save();
            return response()->redirectTo(route('product.list'));
        } else {
            return response()->redirectTo(route('product.list'));
        }
    }

    public function product_delete(Request $req)
    {
        $id = $req->query('id');


        $data = Products::find($id);

        Storage::delete('public/' . $data->product_image);



        if ($data->delete()) {
            return response()->json(["msg" => "success", "status" => true,]);
        } else {
            return response()->json(["msg" => "failed", "status" => false,]);
        }
    }
}
