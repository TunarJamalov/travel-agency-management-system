@csrf

<div class="form-grid">
    <label>
        Customer
        <select name="customer_id" required>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" @selected(old('customer_id', $booking->customer_id ?? '') == $customer->id)>
                    {{ $customer->full_name }}
                </option>
            @endforeach
        </select>
    </label>
    <label>
        Tour Package
        <select name="tour_package_id" required>
            @foreach ($packages as $package)
                <option value="{{ $package->id }}" @selected(old('tour_package_id', $booking->tour_package_id ?? '') == $package->id)>
                    {{ $package->title }} - {{ $package->destination->name }}
                </option>
            @endforeach
        </select>
    </label>
    <label>
        Travelers Count
        <input type="number" name="travelers_count" value="{{ old('travelers_count', $booking->travelers_count ?? 1) }}" required>
    </label>
    <label>
        Total Price
        <input type="number" step="0.01" name="total_price" value="{{ old('total_price', $booking->total_price ?? '') }}" required>
    </label>
    <label>
        Status
        <select name="status" required>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $booking->status ?? 'pending') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </label>
    <label class="full">
        Notes
        <textarea name="notes">{{ old('notes', $booking->notes ?? '') }}</textarea>
    </label>
</div>

<button class="button" type="submit">Save</button>
