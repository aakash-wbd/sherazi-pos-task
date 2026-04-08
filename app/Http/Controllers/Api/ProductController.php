<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $perPage = request()->input('per_page') ?? 15;
            $page    = request()->input('page') ?? 1;

            $cacheKey = 'products_page_' . $page . '_per_page_' . $perPage . '_search_' . md5(request()->input('search') ?? '');

            $queries = Cache::tags(['products'])->remember($cacheKey, 3600, function () use ($perPage) {

                $queries = Product::query()->with('category');

                if (request()->has('search') && request()->input('search')) {
                    $keyword = trim(request()->input('search'));
                    $queries = $queries->where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('description', 'like', '%' . $keyword . '%');
                }

                return $queries->orderBy('id', 'desc')
                    ->paginate($perPage)
                    ->through(fn($query) => [
                        'id'       => $query->id,
                        'name'     => $query->name,
                        'price'    => $query->price,
                        'stock'    => $query->stock,
                        'category' => $query->category?->name,
                    ])
                    ->toArray();
            });

            return entityResponse(cPaginate($queries));
        } catch (\Exception $e) {
            return serverError($e);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        try {
            Product::create($request->validated());

            return messageResponse('Product created successfully.', 201, 'success');
        } catch (\Exception $e) {
            return serverError($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            if (!$query = Product::where('id', $id)->first()) {
                return messageResponse('Product not found.', 404, 'error');
            }
            
            return entityResponse($query);
        } catch (\Exception $e) {
            return serverError($e);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, string $id)
    {
        try {
            if (!$query = Product::where('id', $id)->first()) {
                return messageResponse('Product not found.', 404, 'error');
            }

            $query->update($request->validated());

            return messageResponse('Product updated successfully.', 201, 'success');
        } catch (\Exception $e) {
            return serverError($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            if (!$query = Product::where('id', $id)->first()) {
                return messageResponse('Product not found.', 404, 'error');
            }

            $query->delete();

            return messageResponse('Product deleted successfully.', 200, 'success');
        } catch (\Exception $e) {
            return serverError($e);
        }
    }
}
