<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Iniciar una consulta base para el modelo Area
        // $categories = Category::included()->get();
        $complaints=Complaint::included()->filter()->sort()->getOrPaginate();
        return response()->json($complaints);
    }

    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $complaint = Complaint::create($request->all());
        return response()->json($complaint, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Complaint::with(['user','publication'])->findOrFail($id);
    }

   

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update($request->all());
        return response()->json($complaint, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Complaint::destroy($id);
        return response()->json(null, 204);
    }
}
