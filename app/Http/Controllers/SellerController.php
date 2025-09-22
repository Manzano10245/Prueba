<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use App\Http\Requests\StoreSellerRequest;
use App\Http\Requests\UpdateSellerRequest;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function index(Request $request)
    {
        // Iniciar una consulta base para el modelo Area
        // $categories = Category::included()->get();
        $sellers=Seller::included()->filter()->sort()->getOrPaginate();
        return response()->json($sellers);
    }

    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $seller = Seller::create($request->all());
        return response()->json($seller, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Seller::with(['publications'])->findOrFail($id);
    }

   

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $seller = Seller::findOrFail($id);
        $seller->update($request->all());
        return response()->json($seller, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Seller::destroy($id);
        return response()->json(null, 204);
    }
}
