<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductsController extends Controller
{
    public function index()
    {
        return view('products.index');
    }

    public function data()
    {
        $products = Product::query();

        return DataTables::of($products)
            ->addColumn('action', function ($product) {
            return '
                    <button class="btn btn-sm btn-warning btn-edit"
                        data-id="' . $product->id . '"
                        data-name="' . e($product->name) . '"
                        data-category="' . e($product->category) . '"
                        data-price="' . $product->price . '"
                        data-stock="' . $product->stock . '">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger btn-delete"
                        data-id="' . $product->id . '"
                        data-name="' . e($product->name) . '">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                ';
        })
            ->editColumn('price', function ($product) {
            return 'Rp ' . number_format($product->price, 0, ',', '.');
        })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Product::create($request->only('name', 'category', 'price', 'stock'));

        return response()->json(['message' => 'Produk berhasil ditambahkan!']);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product->update($request->only('name', 'category', 'price', 'stock'));

        return response()->json(['message' => 'Produk berhasil diperbarui!']);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus!']);
    }
}
