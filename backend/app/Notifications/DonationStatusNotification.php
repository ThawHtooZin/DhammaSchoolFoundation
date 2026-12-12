<?php

namespace App\Notifications;

use App\Enums\DonationStatus;
use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DonationStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    private readonly DonationStatus $status;

    public function __construct(
        public readonly Donation $donation,
        public readonly ?string $certificateUrl,
        private readonly array $channels,
        public readonly ?string $slipUrl = null,
        public readonly ?string $certificatePreviewUrl = null,
        public readonly ?string $certificateDownloadUrl = null,
        public readonly ?array $certificateDownloadUrls = null,
    ) {
        $this->status = $donation->status;
        $this->afterCommit();
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return $this->channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $approved = $this->status === DonationStatus::Approved;
        $pending = $this->status === DonationStatus::Pending;
        $locale = $this->donation->language;

        return (new MailMessage)
            ->subject(__(match (true) {
                $approved => 'donations.mail.approved_subject',
                $pending => 'donations.mail.pending_subject',
                default => 'donations.mail.rejected_subject',
            }, [], $locale))
            ->view('mail.donation-status', [
                'locale' => $locale,
                'greeting' => __($approved ? 'donations.mail.greeting_approved' : 'donations.mail.greeting_rejected', ['name' => $this->donation->donor_name], $locale),
                'body' => __($approved ? 'donations.mail.approved_body' : ($pending ? 'donations.mail.pending_body' : 'donations.mail.rejected_body'), [], $locale),
                'reason' => $this->status === DonationStatus::Rejected ? __('donations.mail.reason', ['reason' => $this->donation->rejection_reason], $locale) : null,
                'certificateUrl' => $approved ? $this->certificateUrl : null,
                'certificateDownloadUrls' => $approved ? $this->certificateDownloadUrls : null,
                'certificateLabel' => __('donations.mail.certificate_action', [], $locale),
                'slipUrl' => $pending ? $this->slipUrl : null,
                'thanks' => __('donations.mail.thanks', [], $locale),
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'donation_status',
            'donation_id' => $this->donation->id,
            'status' => $this->status->value,
            'donor_name' => $this->donation->donor_name,
            'rejection_reason' => $this->donation->rejection_reason,
            'certificate_url' => $this->certificateUrl,
            'certificate_preview_url' => $this->certificatePreviewUrl,
            'certificate_download_url' => $this->certificateDownloadUrl,
            'slip_url' => $this->slipUrl,
            'language' => $this->donation->language,
        ];
    }
}
