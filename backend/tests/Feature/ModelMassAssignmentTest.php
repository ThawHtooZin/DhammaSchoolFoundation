<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelMassAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_commerce_models_discard_unrecognized_mass_assignment_fields(): void
    {
        foreach ([Item::class, Order::class, OrderItem::class, Payment::class, PaymentMethod::class] as $modelClass) {
            $model = new $modelClass;
            $model->fill(['unexpected_admin_flag' => true]);

            $this->assertArrayNotHasKey('unexpected_admin_flag', $model->getAttributes(), $modelClass);
        }
    }
}
