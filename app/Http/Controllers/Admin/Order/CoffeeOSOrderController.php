<?php

namespace App\Http\Controllers\Admin\Order;

use App\Http\Controllers\Controller;
use App\Models\Admin\Order;
use App\Models\Admin\Product;
use App\Models\Admin\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
            $ids = collect($validated['items'])->pluck('product_id')->sort()->values();
            $products = Product::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $items = collect($validated['items'])->map(function ($item) use ($products, $request) {
                $product = $products->get($item['product_id']);
                $quantity = (int) $item['quantity'];
                $before = (int) $product->stock_quantity;

                if ($before < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => ["Insufficient stock for {$product->name}. Available: {$before}."],
                    ]);
                }

                $after = $before - $quantity;
                $product->stock_quantity = $after;
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'user_id' => $request->user()->id,
                    'type' => 'sale',
                    'quantity_change' => -$quantity,
                    'quantity_before' => $before,
                    'quantity_after' => $after,
                    'reason' => 'Order checkout',
                ]);

                return [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'unit_price' => (float) $product->price,
                    'quantity' => $quantity,
                    'line_total' => round((float) $product->price * $quantity, 2),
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
