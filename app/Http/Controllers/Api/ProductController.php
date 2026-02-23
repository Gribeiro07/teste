<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['category', 'supplier']);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('barcode', $search);
            });
        }

        if ($categoryId = $request->get('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($request->has('active')) {
            $query->where('active', $request->boolean('active'));
        }

        if ($abc = $request->get('abc')) {
            $query->where('abc_classification', $abc);
        }

        $sortBy = $request->get('sort', 'name');
        $sortDir = $request->get('dir', 'asc');
        $query->orderBy($sortBy, $sortDir);

        return response()->json($query->paginate($request->get('per_page', 20)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'sku' => 'required|string|max:50|unique:products',
            'barcode' => 'nullable|string|max:50|unique:products',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'current_stock' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:10',
        ]);

        if ($data['cost_price'] > 0 && $data['sale_price'] > 0) {
            $data['markup'] = round((($data['sale_price'] - $data['cost_price']) / $data['cost_price']) * 100, 2);
            $data['profit_margin'] = round((($data['sale_price'] - $data['cost_price']) / $data['sale_price']) * 100, 2);
        }

        $product = Product::create($data);
        return response()->json($product->load(['category', 'supplier']), 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($product->load(['category', 'supplier', 'stockMovements' => fn($q) => $q->latest('created_at')->limit(20)]));
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate([
            'sku' => "sometimes|string|max:50|unique:products,sku,{$product->id}",
            'barcode' => "nullable|string|max:50|unique:products,barcode,{$product->id}",
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_price' => 'sometimes|numeric|min:0',
            'sale_price' => 'sometimes|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:10',
            'active' => 'nullable|boolean',
        ]);

        $product->update($data);

        if ($product->cost_price > 0 && $product->sale_price > 0) {
            $product->update([
                'markup' => round((($product->sale_price - $product->cost_price) / $product->cost_price) * 100, 2),
                'profit_margin' => round((($product->sale_price - $product->cost_price) / $product->sale_price) * 100, 2),
            ]);
        }

        return response()->json($product->fresh()->load(['category', 'supplier']));
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->update(['active' => false]);
        return response()->json(['message' => 'Produto desativado com sucesso.']);
    }

    public function searchByBarcode(Request $request): JsonResponse
    {
        $request->validate(['barcode' => 'required|string']);
        $product = Product::where('barcode', $request->barcode)->where('active', true)->first();

        if (!$product) {
            return response()->json(['message' => 'Produto nao encontrado.'], 404);
        }
        return response()->json($product);
    }
}
