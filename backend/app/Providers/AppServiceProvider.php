<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Payment;
use App\Policies\OrderPolicy;
use App\Policies\PaymentPolicy;
use App\Services\ProductImageOptimizationService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(ProductImageOptimizationService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);
    }
}
