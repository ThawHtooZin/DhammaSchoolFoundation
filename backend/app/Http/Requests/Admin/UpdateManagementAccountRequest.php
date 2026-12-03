<?php

namespace App\Http\Requests\Admin;

use App\Models\ManagementAccount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateManagementAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $routeAccount = $this->route('account');
        $accountId = $routeAccount instanceof ManagementAccount ? $routeAccount->getKey() : $routeAccount;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('management_accounts', 'email')->ignore($accountId),
            ],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ];
    }
}
