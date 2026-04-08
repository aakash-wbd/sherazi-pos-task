<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ReportController extends Controller
{
    public function salesReport()
    {
        try {
            $perPage = request()->input('per_page') ?? 15;
            $queries = OrderItem::with(['order.customer', 'product']);

            $queries = $queries->paginate($perPage)->through(fn($item) => [
                'order_id'     => $item->order?->id,
                'product_name' => $item->product?->name,
                'qty'          => $item->quantity,
                'total'        => round($item->quantity * ($item->product?->price ?? 0), 2),
                'customer'     => $item->order->customer?->name,
            ])->toArray();

            return entityResponse(cPaginate($queries));
        } catch (\Exception $e) {
            return serverError($e);
        }
    }

    public function dashboardReport()
    {
        try {
            $data = Cache::tags(['dashboard'])->remember('dashboard', 60 * 60, function () {
                $totalProducts = Product::count();
                $totalOrders   = Order::count();
                $totalRevenue  = round(Order::where('status', 'completed')->sum('total_amount'), 2);

                $categories  = Category::select(['id', 'name'])->get();
                $topProducts = Product::select(['id', 'name', 'sold_count'])->orderByDesc('sold_count')->limit(5)->get();

                return [
                    'total_products' => $totalProducts,
                    'total_orders'   => $totalOrders,
                    'total_revenue'  => $totalRevenue,
                    'categories'     => $categories,
                    'top_products'   => $topProducts,
                ];
            });

            return entityResponse($data);
        } catch (\Exception $e) {
            return serverError($e);
        }
    }
}
