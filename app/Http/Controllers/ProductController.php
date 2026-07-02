<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Traemos productos con su relación 'category' cargada (eager loading)
        $products = Product::with('category')->get();
        // Traemos las categorías para el select de la modal
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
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
    public function store(StoreProductRequest $request)
    {
        // Guardamos el producto
        $product = Product::create($request->all());

        // Retornamos JSON con la relación de la categoría cargada
        return response()->json([
            'success' => true,
            'message' => 'Producto creado con éxito',
            'product' => $product->load('category')
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {

        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreProductRequest $request, Product $product)
    {
        // Actualizamos los datos
        $product->update($request->all());

        // Retornamos el producto actualizado con su categoría
        return response()->json([
            'success' => true,
            'message' => 'Producto actualizado con éxito',
            'product' => $product->load('category')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Eliminamos el registro
        $product->delete();

        // Retornamos una respuesta JSON de éxito
        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado con éxito'
        ]);
    }
}
