<?php

namespace App\Http\Controllers\Admin\Analytics;

use App\Http\Controllers\Controller;
use App\Models\Admin\Order;
use App\Models\Admin\CoffeeOSSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CoffeeOSAnalyticsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'range' => ['sometimes', 'in:7d,30d,90d,12m'],
        ]);

        $range = $validated['range'] ?? '30d';
        $start = match ($range) {
            '7d' => now()->subDays(6)->startOfDay(),
            '90d' => now()->subDays(89)->startOfDay(),
            '12m' => now()->subMonths(11)->startOfMonth(),
            default => now()->subDays(29)->startOfDay(),
        };

        $orders = Order::query()
            ->where('created_at', '>=', $start)
            ->orderBy('created_at')
            ->get(['id', 'total_price', 'items', 'status', 'created_at']);

        $revenue = (float) $orders->sum('total_price') / 100;
        $units = 0;
        $products = [];
        $daily = [];

        foreach ($orders as $order) {
            $date = $range === '12m'
                ? $order->created_at->copy()->startOfMonth()->toDateString()
                : $order->created_at->toDateString();
            $daily[$date] ??= ['date' => $date, 'revenue' => 0, 'orders' => 0];
            $daily[$date]['revenue'] += (float) $order->total_price / 100;
            $daily[$date]['orders']++;

            foreach (($order->items ?? []) as $item) {
                $quantity = (int) ($item['quantity'] ?? 0);
                $units += $quantity;
                $key = (string) ($item['product_id'] ?? $item['name'] ?? 'unknown');
                $products[$key] ??= [
                    'product_id' => $item['product_id'] ?? null,
                    'name' => $item['name'] ?? 'Unknown product',
                    'units_sold' => 0,
                    'revenue' => 0,
                ];
                $products[$key]['units_sold'] += $quantity;
                $products[$key]['revenue'] += (float) ($item['line_total'] ?? 0);
            }
        }

        $days = $range === '12m' ? 12 : (int) substr($range, 0, -1);
        $series = [];
        for ($offset = 0; $offset < $days; $offset++) {
            $date = $range === '12m'
                ? $start->copy()->addMonths($offset)->startOfMonth()->toDateString()
                : $start->copy()->addDays($offset)->toDateString();
            $series[] = $daily[$date] ?? ['date' => $date, 'revenue' => 0, 'orders' => 0];
        }

        return response()->json([
            'range' => $range,
            'summary' => [
                'revenue' => $revenue,
                'orders' => $orders->count(),
                'average_order_value' => $orders->isEmpty() ? 0 : $revenue / $orders->count(),
                'units_sold' => $units,
            ],
            'series' => $series,
            'top_products' => collect($products)->sortByDesc('units_sold')->take(8)->values(),
            'generated_at' => now()->toIso8601String(),
            'currency' => CoffeeOSSetting::query()->value('currency') ?? 'USD',
        ]);
    }
}
