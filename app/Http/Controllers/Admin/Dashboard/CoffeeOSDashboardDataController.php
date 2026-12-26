<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Admin\Customer;
use App\Models\Admin\Order;
use App\Models\Admin\Product;
use Illuminate\Http\JsonResponse;

class CoffeeOSDashboardDataController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'summary' => [
                'products' => Product::count(),
                'customers' => Customer::count(),
                'orders' => Order::count(),
                'revenue' => (float) Order::sum('total_price') / 100,
            ],
            'products' => Product::query()
                ->select(['id', 'name', 'description', 'price', 'image_location'])
                ->orderBy('name')
                ->limit(8)
                ->get(),
        ]);
    }
}
