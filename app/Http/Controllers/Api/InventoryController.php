<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryRequest;
use App\Models\Inventory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InventoryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return Inventory::with('product.supplier')->paginate(15)->response();
    }

    public function store(StoreInventoryRequest $request): JsonResponse
    {
        $inventory = Inventory::create($request->validated());

        return response()->json($inventory->load('product'), 201);
    }

    public function show(Inventory $inventory): JsonResponse
    {
        return response()->json($inventory->load('product.supplier'));
    }

    public function update(StoreInventoryRequest $request, Inventory $inventory): JsonResponse
    {
        $inventory->update($request->validated());

        return response()->json($inventory->load('product'));
    }

    public function destroy(Inventory $inventory): JsonResponse
    {
        $inventory->delete();

        return response()->json(null, 204);
    }
}

