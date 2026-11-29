<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Admin\Product;
use App\Models\Admin\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CoffeeOSInventoryController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::query()
            ->select(['id', 'name', 'description', 'price', 'stock_quantity', 'low_stock_threshold'])
            ->orderBy('name')
            ->paginate(20);

        return response()->json($products);
    }

    public function movements(): JsonResponse
    {
        return response()->json(
            StockMovement::with(['product:id,name', 'user:id,name'])
                ->latest()
                ->paginate(25)
        );
    }

    public function adjust(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:received,used,adjustment'],
            'quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $movement = DB::transaction(function () use ($data, $product, $request) {
            $locked = Product::query()->lockForUpdate()->findOrFail($product->id);
            $before = (int) $locked->stock_quantity;
            $quantity = (int) $data['quantity'];
            if ($data['type'] !== 'adjustment' && $quantity < 1) {
                throw ValidationException::withMessages(['quantity' => ['Quantity must be at least 1 for received or used movements.']]);
            }
            $after = match ($data['type']) {
                'received' => $before + $quantity,
                'used' => $before - $quantity,
                'adjustment' => $quantity,
            };

            if ($after < 0) {
                throw ValidationException::withMessages([
                    'quantity' => ['This adjustment would make stock negative.'],
                ]);
            }

            $locked->stock_quantity = $after;
            $locked->save();

            return StockMovement::create([
                'product_id' => $locked->id,
                'product_name' => $locked->name,
                'user_id' => $request->user()->id,
                'type' => $data['type'],
                'quantity_change' => $after - $before,
                'quantity_before' => $before,
                'quantity_after' => $after,
                'reason' => $data['reason'] ?? null,
            ]);
        });

        return response()->json([
            'data' => $movement->load(['product:id,name', 'user:id,name']),
        ], 201);
    }
}
