<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Validation rules shared by store() and update().
     *
     * @return array<string, string>
     */
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();

        return view('products.products', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        try {
            Product::create($data);
        } catch (Throwable $e) {
            Log::error('Failed to create product', ['exception' => $e]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Product could not be created. Please try again.');
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.product', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules());

        try {
            $product->update($data);
        } catch (Throwable $e) {
            Log::error('Failed to update product', ['product_id' => $product->id, 'exception' => $e]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Product could not be updated. Please try again.');
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        try {
            $product->delete();
        } catch (Throwable $e) {
            Log::error('Failed to delete product', ['product_id' => $product->id, 'exception' => $e]);

            return redirect()->route('products.index')
                ->with('error', 'Product could not be deleted. Please try again.');
        }

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
