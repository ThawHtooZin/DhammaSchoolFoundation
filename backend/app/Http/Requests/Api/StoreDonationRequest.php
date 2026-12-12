<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['idempotency_key' => $this->header('Idempotency-Key')]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'donor_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32', 'regex:/^\+?[0-9][0-9\s()-]{5,30}$/'],
            'amount' => ['required', 'integer', 'min:1'],
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')->where('is_active', true)],
            'message' => ['nullable', 'string', 'max:2000'],
            'payment_slip' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:5120'],
            'language' => ['required', Rule::in(['en', 'my'])],
            'idempotency_key' => ['required', 'uuid'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        $language = $this->input('language');
        $locale = in_array($language, ['en', 'my'], true) ? $language : 'en';
        $messages = [];

        foreach ([
            'donor_name' => 'donor_name',
            'email' => 'email',
            'phone' => 'phone',
            'amount' => 'amount',
            'payment_method_id' => 'payment_method_id',
            'message' => 'message',
            'payment_slip' => 'payment_slip',
            'language' => 'language',
            'idempotency_key' => 'idempotency_key',
        ] as $field => $label) {
            foreach (['required', 'string', 'email', 'integer', 'min', 'max', 'image', 'mimes', 'extensions', 'uuid', 'in', 'exists'] as $rule) {
                $messages["{$field}.{$rule}"] = trans(
                    "donations.validation.{$rule}",
                    ['attribute' => trans("donations.fields.{$label}", [], $locale)],
                    $locale,
                );
            }
        }

        return $messages;
    }
}
