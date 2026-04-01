<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class InventoryController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('inventory/index', [
            'inventories' => Inventory::with('product.supplier')->paginate(15)
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('inventory/create', [
            'products' => Product::with('supplier')->get(),
        ]);
    }

    public function store(\App\Http\Requests\StoreInventoryRequest $request): RedirectResponse
    {
        Inventory::create($request->validated());

        return redirect()->route('inventory.index');
    }

    public function edit(Inventory $inventory): Response
    {
        return Inertia::render('inventory/edit', [
            'inventory' => $inventory->load('product'),
            'products' => Product::with('supplier')->get(),
        ]);
    }

    public function update(\App\Http\Requests\StoreInventoryRequest $request, Inventory $inventory): RedirectResponse
    {
        $inventory->update($request->validated());

        return redirect()->route('inventory.index');
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        $inventory->delete();

        return redirect()->route('inventory.index');
    }
}

