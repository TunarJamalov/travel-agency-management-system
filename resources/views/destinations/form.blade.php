@csrf

<div class="form-grid">
    <label>
        Name
        <input name="name" value="{{ old('name', $destination->name ?? '') }}" required>
    </label>
    <label>
        Country
        <input name="country" value="{{ old('country', $destination->country ?? '') }}" required>
    </label>
    <label>
        City
        <input name="city" value="{{ old('city', $destination->city ?? '') }}">
    </label>
    <label>
        Active
        <select name="is_active">
            <option value="1" @selected(old('is_active', $destination->is_active ?? true))>Yes</option>
            <option value="0" @selected(! old('is_active', $destination->is_active ?? true))>No</option>
        </select>
    </label>
    <label class="full">
        Description
        <textarea name="description">{{ old('description', $destination->description ?? '') }}</textarea>
    </label>
</div>

<button class="button" type="submit">Save</button>
