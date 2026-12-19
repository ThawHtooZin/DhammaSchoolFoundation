<?php

namespace App\Jobs;

use App\Services\PasswordResetCodeService;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendPasswordResetCode implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public string $email, public string $locale) {}

    public function handle(PasswordResetCodeService $service): void
    {
        $service->sendCode($this->email, $this->locale);
    }
}
