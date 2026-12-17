<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProductImageOptimizationService;
use Illuminate\Http\RedirectResponse;

class ProductImageOptimizationController extends Controller
{
    public function store(ProductImageOptimizationService $images): RedirectResponse
    {
        $connection = config('queue.default');
        $driver = config("queue.connections.{$connection}.driver");
        if (! in_array($driver, ['database', 'redis', 'sqs', 'beanstalkd'], true)) {
            return redirect()->route('admin.items.index')->with('error', 'Configure an asynchronous queue before starting bulk image optimization.');
        }

        if (! function_exists('imagewebp') || ! (gd_info()['WebP Support'] ?? false)) {
            return redirect()->route('admin.items.index')->with('error', 'PHP GD with WebP support is required for image optimization.');
        }

        if (! $images->startBulk()) {
            return redirect()->route('admin.items.index')->with('error', 'A product image optimization is already running.');
        }

        return redirect()->route('admin.items.index')->with('success', 'Product image optimization has been queued. Refresh this page to see progress.');
    }
}
