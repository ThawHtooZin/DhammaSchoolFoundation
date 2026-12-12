<div class="form-grid payment-method-form">
    <div class="form-field">
        <label for="provider-name">Payment provider name</label>
        <input class="form-control" id="provider-name" name="provider_name" value="{{ old('provider_name', $paymentMethod?->provider_name ?? '') }}" maxlength="100" placeholder="e.g. AYA Pay" required>
    </div>
    <div class="form-field">
        <label for="provider-logo">Provider logo photo</label>
        @if ($paymentMethod?->logo_path)
            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($paymentMethod->logo_path) }}" alt="{{ $paymentMethod->provider_name }} logo" style="display:block;width:48px;height:48px;object-fit:contain;margin-bottom:8px">
        @endif
        <input class="form-control" id="provider-logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp" @required(! $paymentMethod?->logo_path)>
        <small class="text-muted">JPG, PNG, or WebP, up to 2 MB.</small>
    </div>
    <div class="form-field">
        <label for="account-name">Account name</label>
        <input class="form-control" id="account-name" name="account_name" value="{{ old('account_name', $paymentMethod->account_name ?? '') }}" maxlength="255" required>
    </div>
    <div class="form-field">
        <label for="phone-number">Phone number</label>
        <input class="form-control" id="phone-number" name="phone_number" type="tel" value="{{ old('phone_number', $paymentMethod->phone_number ?? '') }}" maxlength="32" inputmode="tel" pattern="\+?[0-9][0-9 ()-]{5,30}" title="Use digits, spaces, +, parentheses, or hyphens." oninput="this.value = this.value.replace(/[^0-9+() -]/g, '').replace(/(?!^)\+/g, '')" required>
    </div>
</div>
