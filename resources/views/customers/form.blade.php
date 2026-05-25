@csrf

<div class="form-grid">
    <label>
        Full Name
        <input name="full_name" value="{{ old('full_name', $customer->full_name ?? '') }}" required>
    </label>
    <label>
        Email
        <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" required>
    </label>
    <label>
        Phone
        <input name="phone" value="{{ old('phone', $customer->phone ?? '') }}">
    </label>
    <label>
        Passport Number
        <input name="passport_number" value="{{ old('passport_number', $customer->passport_number ?? '') }}">
    </label>
</div>

<button class="button" type="submit">Save</button>
