<?php

namespace App\Jobs;

use App\Services\AccountDeletionCodeService;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

class SendAccountDeletionCode implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public string $email, public string $code, public string $locale) {}

    public function handle(AccountDeletionCodeService $service): void
    {
        if (! $service->isCurrentCode($this->email, $this->code)) {
            return;
        }

        $subject = $this->locale === 'my' ? 'အကောင့်ဖျက်ရန် အတည်ပြုကုဒ်' : 'Your account deletion code';
        $body = $this->locale === 'my'
            ? "အကောင့်ဖျက်ရန် အတည်ပြုကုဒ်မှာ {$this->code} ဖြစ်ပါသည်။\nကုဒ်သည် ၁၀ မိနစ်အတွင်း သက်တမ်းကုန်ပါမည်။ သင်မတောင်းဆိုခဲ့ပါက ဤအီးမေးလ်ကို လျစ်လျူရှုပါ။"
            : "Your account deletion code is {$this->code}.\nIt expires in 10 minutes. If you did not request this, ignore this email.";

        Mail::mailer('resend_smtp')->raw($body, function (Message $message) use ($subject): void {
            $message->from('no-reply@dhammaschoolfoundation.org', 'Dhamma School Foundation')
                ->to($this->email)
                ->subject($subject);
        });
    }
}
