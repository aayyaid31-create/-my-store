<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
   private function products()
{
    $products = [
        1 => ["name" => "Bag", "price" => 30, "category" => "Fashion", "description" => "Small bag"],
        2 => ["name" => "Watch", "price" => 45, "category" => "Accessories", "description" => "Smart watch"],
        3 => ["name" => "Shoes", "price" => 40, "category" => "Fashion", "description" => "Sport shoes"],
        4 => ["name" => "Cup", "price" => 10, "category" => "Home", "description" => "Coffee cup"],
        5 => ["name" => "Book", "price" => 15, "category" => "Education", "description" => "Small book"],
    ];

    return $products;
}



   
    public function index()
    {
        $products=$this->products();
        return view ("store.index",["products"=>$products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products=$this->products();
        if(!isset ($products[$id])){
            abort(404);
        }
        
        $product=$products[$id];
        return view("store.show",["product"=>$product]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
