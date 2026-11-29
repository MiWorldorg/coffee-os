<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\Admin\CoffeeOSSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CoffeeOSSettingsController extends Controller
{
    public function show(): JsonResponse
    {
        $settings = CoffeeOSSetting::query()->firstOrCreate([], [
            'business_name' => config('app.name', 'Bean & Bloom'),
            'currency' => 'USD',
            'timezone' => config('app.timezone', 'UTC'),
        ]);

        return response()->json(['data' => $settings]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:120'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'timezone' => ['required', 'timezone'],
            'receipt_footer' => ['nullable', 'string', 'max:500'],
        ]);

        $settings = CoffeeOSSetting::query()->firstOrCreate([], [
            'business_name' => config('app.name', 'Bean & Bloom'),
            'currency' => 'USD',
            'timezone' => config('app.timezone', 'UTC'),
        ]);
        $settings->fill($validated)->save();

        return response()->json(['data' => $settings->fresh()]);
    }
}
