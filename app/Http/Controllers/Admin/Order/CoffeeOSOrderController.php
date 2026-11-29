<?php

namespace App\Http\Controllers\Admin\Order;

use App\Http\Controllers\Controller;
use App\Models\Admin\Order;
use App\Models\Admin\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoffeeOSOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user:id,name')
            ->latest()
            ->paginate(15);

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $order = DB::transaction(function () use ($validated, $request) {
            $products = Product::whereIn('id', collect($validated['items'])->pluck('product_id'))
                ->get()
                ->keyBy('id');

            $items = collect($validated['items'])->map(function ($item) use ($products) {
                $product = $products->get($item['product_id']);
                return [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'unit_price' => (float) $product->price,
                    'quantity' => (int) $item['quantity'],
                    'line_total' => round((float) $product->price * (int) $item['quantity'], 2),
                ];
            })->values();

            return Order::create([
                'user_id' => $request->user()->id,
                'status' => 0,
                'items' => $items->all(),
                'total_price' => (int) round($items->sum('line_total') * 100),
            ]);
        });

        return response()->json(['data' => $order], 201);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'integer', 'in:0,1'],
        ]);

        $order->update(['status' => $validated['status']]);

        return response()->json(['data' => $order->fresh()]);
    }
}
