<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SupplierController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('supplier/index', [
            'suppliers' => Supplier::with('products.inventory')->paginate(15)
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('supplier/create');
    }

    public function store(\App\Http\Requests\StoreSupplierRequest $request): RedirectResponse
    {
        Supplier::create($request->validated());

        return redirect()->route('supplier.index');
    }

    public function edit(Supplier $supplier): Response
    {
        return Inertia::render('supplier/edit', [
            'supplier' => $supplier->load('products'),
        ]);
    }

    public function update(\App\Http\Requests\StoreSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($request->validated());

        return redirect()->route('supplier.index');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $supplier->delete();

        return redirect()->route('supplier.index');
    }
}

