<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // muestra la lista de todos los productos
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    // esta parte se encarga de mostrar el formulario vacío
    public function create()
    {
        return view('products.create');
    }

    // 3. Valida y guarda el producto nuevo en SQLite
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Producto creado correctamente.');
    }

    // Muestra el formulario con los datos del producto a editar
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Valida y guarda los cambios en SQLite
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // Borra el producto de SQLite
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}