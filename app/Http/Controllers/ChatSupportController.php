<?php

namespace App\Http\Controllers;

use App\Models\ChatSupport;
use App\Http\Requests\StoreChatSupportRequest;
use App\Http\Requests\UpdateChatSupportRequest;
use Illuminate\Http\Request;

class ChatSupportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Iniciar una consulta base para el modelo Area
        // $categories = Category::included()->get();
        $chatSupports=ChatSupport::included()->filter()->sort()->getOrPaginate();
        return response()->json($chatSupports);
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
        $chatSupport = ChatSupport::create($request->all());
        return response()->json($chatSupport, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return ChatSupport::with(['user'])->findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ChatSupport $chatSupport)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $chatSupport = ChatSupport::findOrFail($id);
        $chatSupport->update($request->all());
        return response()->json($chatSupport, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        ChatSupport::destroy($id);
        return response()->json(null, 204);
    }
}
