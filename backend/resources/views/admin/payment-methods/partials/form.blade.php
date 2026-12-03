<div class="form-grid">
    <div class="form-field">
        <label for="method-name">Name</label>
        <input class="form-control" id="method-name" name="name" value="{{ old('name', $paymentMethod->name ?? '') }}" maxlength="255" required>
    </div>
    <div class="form-field">
        <label for="account-name">Account name</label>
        <input class="form-control" id="account-name" name="account_name" value="{{ old('account_name', $paymentMethod->account_name ?? '') }}" maxlength="255" required>
    </div>
    <div class="form-field">
        <label for="account-number">Account number</label>
        <input class="form-control" id="account-number" name="account_number" value="{{ old('account_number', $paymentMethod->account_number ?? '') }}" maxlength="255" required>
    </div>
    <div class="form-field full">
        <label for="instructions">Instructions</label>
        <textarea class="form-control" id="instructions" name="instructions" maxlength="5000" required>{{ old('instructions', $paymentMethod->instructions ?? '') }}</textarea>
    </div>
</div>
