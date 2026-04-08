<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $perPage = request()->input('per_page') ?? 15;
            $queries = Order::query();

            if (request()->has('status') && request()->input('status')) {
                $queries = $queries->where(['status' => request()->input('status')]);
            }

            $queries = $queries->select(['id', 'customer_id', 'total_amount', 'status', 'created_at'])
                ->with('customer:id,name')
                ->withCount('items')
                ->orderBy('id', 'desc')
                ->paginate($perPage)
                ->through(fn($q) => [
                    'id'          => $q->id,
                    'customer'    => $q->customer?->name,
                    'total'       => round($q->total_amount, 2),
                    'status'      => $q->status,
                    'items_count' => $q->items_count,
                    'created_at'  => $q->created_at->toDateTimeString(),
                ])
                ->toArray();

            return entityResponse(cPaginate($queries));
        } catch (\Exception $e) {
            return serverError($e);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OrderRequest $request)
    {
        try {
            $payload     = $request->validated();
            $failedItems = [];

            DB::transaction(function () use ($payload, &$failedItems) {
                $totalAmount = 0;

                $query = Order::create([
                    'customer_id'  => $payload['customer_id'],
                    'total_amount' => 0,
                    'status'       => 'pending',
                ]);

                $productIds = collect($payload['items'])->pluck('product_id')->toArray();
                $products   = Product::whereIn('id', $productIds)->get()->keyBy('id');

                foreach ($payload['items'] as $item) {
                    $product = $products[$item['product_id']] ?? null;

                    if (!$product || $product->stock < $item['quantity']) {
                        $failedItems[] = [
                            'product_id' => $item['product_id'],
                            'reason'     => !$product ? 'Not found' : "Insufficient stock ({$product->stock})",
                        ];
                        continue;
                    }

                    OrderItem::create([
                        'order_id'   => $query->id,
                        'product_id' => $item['product_id'],
                        'quantity'   => $item['quantity'],
                        'unit_price' => $product->price,
                    ]);

                    $product->decrement('stock', $item['quantity']);

                    $totalAmount += $product->price * $item['quantity'];
                }
                $query->update(['total_amount' => $totalAmount]);
            });

            if (count($failedItems) > 0) {
                return messageResponse("Order created successfully. Some items failed", 201, 'success');
            }

            return messageResponse('Order created successfully.', 201, 'success');
        } catch (\Exception $e) {
            return serverError($e);
        }
    }
}
