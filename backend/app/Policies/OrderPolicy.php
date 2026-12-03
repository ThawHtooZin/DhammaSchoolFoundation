<?php

namespace App\Policies;

use App\Models\ManagementAccount;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User|ManagementAccount $actor, Order $order): bool
    {
        if ($actor instanceof ManagementAccount) {
            return $actor->can('orders.view');
        }

        return (int) $order->user_id === (int) $actor->id;
    }

    public function cancel(User $user, Order $order): bool
    {
        return (int) $order->user_id === (int) $user->id;
    }
}
