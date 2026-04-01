<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('products/index', [
            'products' => Product::with('supplier', 'inventory')->paginate(15)
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('products/create', [
            'suppliers' => Supplier::all(),
        ]);
    }

    public function store(\App\Http\Requests\StoreProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        return redirect()->route('products.index');
    }

    public function edit(Product $product): Response
    {
        return Inertia::render('products/edit', [
            'product' => $product->load('supplier'),
            'suppliers' => Supplier::all(),
        ]);
    }

    public function update(\App\Http\Requests\StoreProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('products.index');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index');
    }
}

