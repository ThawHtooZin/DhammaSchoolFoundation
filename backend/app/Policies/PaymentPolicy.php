<?php

namespace App\Policies;

use App\Models\ManagementAccount;
use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewSlip(User|ManagementAccount $actor, Payment $payment): bool
    {
        if ($actor instanceof ManagementAccount) {
            return $actor->can('orders.view');
        }

        return (int) $payment->order()->value('user_id') === (int) $actor->id;
    }
}
