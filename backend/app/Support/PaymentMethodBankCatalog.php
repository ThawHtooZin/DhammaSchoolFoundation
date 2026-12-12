<?php

namespace App\Support;

class PaymentMethodBankCatalog
{
    /** @return array<string, array{label: string, logo_text: string, logo_color: string}> */
    public static function all(): array
    {
        return [
            'kbzpay' => ['label' => 'KBZPay', 'logo_text' => 'KBZ', 'logo_color' => '#0754a5'],
            'aya_pay' => ['label' => 'AYA Pay', 'logo_text' => 'AYA', 'logo_color' => '#c8102e'],
            'cb_pay' => ['label' => 'CB Pay', 'logo_text' => 'CB', 'logo_color' => '#126b48'],
            'wavepay' => ['label' => 'WavePay', 'logo_text' => 'W', 'logo_color' => '#e5007d'],
            'uabpay' => ['label' => 'uabpay', 'logo_text' => 'uab', 'logo_color' => '#00843d'],
            'kb_pay' => ['label' => 'KB Pay', 'logo_text' => 'KB', 'logo_color' => '#244b9b'],
            'citizens_pay' => ['label' => 'Citizens Pay', 'logo_text' => 'CTZ', 'logo_color' => '#0073a8'],
            'one_pay' => ['label' => 'One Pay', 'logo_text' => 'ONE', 'logo_color' => '#159447'],
            'momoney' => ['label' => 'MoMoney', 'logo_text' => 'MO', 'logo_color' => '#008f4c'],
            'a_plus_wallet' => ['label' => 'A+ Wallet', 'logo_text' => 'A+', 'logo_color' => '#c62828'],
            'mytelpay' => ['label' => 'MytelPay', 'logo_text' => 'MY', 'logo_color' => '#e53935'],
            'mpt_pay' => ['label' => 'MPT Pay', 'logo_text' => 'MPT', 'logo_color' => '#087bbf'],
            'ok_dollar' => ['label' => 'OK$', 'logo_text' => 'OK$', 'logo_color' => '#f27c00'],
            'mab_mobile' => ['label' => 'MAB Mobile Banking', 'logo_text' => 'MAB', 'logo_color' => '#174a7c'],
            'yoma_bank' => ['label' => 'Yoma Bank', 'logo_text' => 'YOMA', 'logo_color' => '#00866a'],
            'agd_one_pay' => ['label' => 'AGD One Pay', 'logo_text' => 'AGD', 'logo_color' => '#b38800'],
        ];
    }

    /** @return array{label: string, logo_text: string, logo_color: string} */
    public static function get(string $bank): array
    {
        return self::all()[$bank] ?? ['label' => $bank, 'logo_text' => mb_strtoupper(mb_substr($bank, 0, 3)), 'logo_color' => '#52665e'];
    }
}
