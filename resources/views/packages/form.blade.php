@csrf

<div class="form-grid">
    <label>
        Destination
        <select name="destination_id" required>
            @foreach ($destinations as $destination)
                <option value="{{ $destination->id }}" @selected(old('destination_id', $package->destination_id ?? '') == $destination->id)>
                    {{ $destination->name }} - {{ $destination->country }}
                </option>
            @endforeach
        </select>
    </label>
    <label>
        Title
        <input name="title" value="{{ old('title', $package->title ?? '') }}" required>
    </label>
    <label>
        Price
        <input type="number" step="0.01" name="price" value="{{ old('price', $package->price ?? '') }}" required>
    </label>
    <label>
        Duration Days
        <input type="number" name="duration_days" value="{{ old('duration_days', $package->duration_days ?? '') }}" required>
    </label>
    <label>
        Available Seats
        <input type="number" name="available_seats" value="{{ old('available_seats', $package->available_seats ?? 0) }}" required>
    </label>
    <label>
        Starts At
        <input type="date" name="starts_at" value="{{ old('starts_at', optional($package->starts_at ?? null)->format('Y-m-d')) }}">
    </label>
    <label>
        Active
        <select name="is_active">
            <option value="1" @selected(old('is_active', $package->is_active ?? true))>Yes</option>
            <option value="0" @selected(! old('is_active', $package->is_active ?? true))>No</option>
        </select>
    </label>
    <label class="full">
        Description
        <textarea name="description">{{ old('description', $package->description ?? '') }}</textarea>
    </label>
</div>

<button class="button" type="submit">Save</button>
