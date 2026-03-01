<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
   
   public function index()
{
    $products = Product::with("user")->latest()->get();

    return response()->json([
                "message" => "Products fetched successfully",
                $products
    ]);
}

   
    
public function store(Request $request)
{
    $data = $request->validate([
        "name"=>"required|string",
        "description"=>"nullable|string",
        "price"=>"required|numeric"
    ]);

    $data["user_id"] = $request->user()->id;

    $product = Product::create($data);

    return response()->json($product,201);
}
   
   

   public function update(Request $request, Product $product)
{
    if ($request->user()->id !== $product->user_id) {
        return response()->json([
            "message" => "Unauthorized"
        ], 403);
    }

    $data = $request->validate([
        "name"=>"sometimes|string",
        "description"=>"nullable|string",
        "price"=>"sometimes|numeric"
    ]);

    $product->update($data);

    return response()->json($product);
}

    public function destroy(Request $request, Product $product)
{
    if ($request->user()->id !== $product->user_id) {
        return response()->json([
            "message"=>"Unauthorized"
        ],403);
    }

    $product->delete();

    return response()->json([
        "message"=>"Product deleted"
    ]);
}
}
