<?php

namespace App\Jobs;

use App\Services\RegistrationCodeService;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

class SendRegistrationCode implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public string $email, public string $code, public string $locale) {}

    public function handle(RegistrationCodeService $service): void
    {
        if (! $service->isCurrentCode($this->email, $this->code)) {
            return;
        }

        $subject = $this->locale === 'my' ? 'အကောင့်အတည်ပြုကုဒ်' : 'Your registration code';
        $expiry = $this->locale === 'my'
            ? 'ဤကုဒ်သည် ၁၀ မိနစ်အတွင်း သက်တမ်းကုန်ပါမည်။'
            : 'This code expires in 10 minutes.';
        $ignore = $this->locale === 'my'
            ? 'သင်မတောင်းဆိုခဲ့ပါက ဤအီးမေးလ်ကို လျစ်လျူရှုပါ။'
            : 'If you did not request this, ignore this email.';

        Mail::mailer('resend_smtp')->send(
            ['html' => 'mail.registration-code', 'text' => 'mail.registration-code-text'],
            ['locale' => $this->locale, 'subject' => $subject, 'code' => $this->code, 'expiry' => $expiry, 'ignore' => $ignore],
            function (Message $message) use ($subject): void {
                $message->from('no-reply@dhammaschoolfoundation.org', 'Dhamma School Foundation')
                    ->to($this->email)
                    ->subject($subject);
            },
        );
    }
}
