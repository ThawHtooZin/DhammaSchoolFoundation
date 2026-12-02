<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class Staff extends Authenticatable
{
    use Notifiable;

    protected $table = 'staff';

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
