<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function produtos() {

        $products = Product::all();

    
        return view('produtos', ['products'=>$products]);
    }

        public function create() {
        return view('products.create_product');

    }

    public function store(Request $request){
        // validação básica
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        // cria o produto no banco
        Product::create(['name' => $request->name]);

        return redirect()->route('produtos')->with('success', 'Produto cadastrado!');
    }
}
