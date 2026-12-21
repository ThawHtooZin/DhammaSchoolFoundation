<?php

namespace Tests;

use App\Jobs\SendRegistrationCode;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Queue;

abstract class TestCase extends BaseTestCase
{
    protected function registrationCode(string $email): string
    {
        config(['mail.mailers.resend_smtp.password' => 'testing']);
        Queue::fake([SendRegistrationCode::class]);

        $this->postJson('/api/register/code', ['email' => $email])->assertAccepted();

        $job = Queue::pushed(SendRegistrationCode::class)->last();
        $this->assertNotNull($job);

        return $job->code;
    }
}
