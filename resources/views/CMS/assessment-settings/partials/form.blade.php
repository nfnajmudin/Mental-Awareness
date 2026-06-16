<div class="mb-3">
    <label for="category" class="form-label">Category</label>
    <select id="category" name="category" class="form-select" required>
        @foreach($categories as $value => $label)
            <option value="{{ $value }}" @selected(old('category', $setting->category ?? '') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label for="severity" class="form-label">Severity</label>
    <select id="severity" name="severity" class="form-select" required>
        @foreach($severities as $severity)
            <option value="{{ $severity }}" @selected(old('severity', $setting->severity ?? '') === $severity)>{{ $severity }}</option>
        @endforeach
    </select>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="min_score" class="form-label">Minimum score</label>
        <input id="min_score" name="min_score" type="number" min="0" class="form-control"
            value="{{ old('min_score', $setting->min_score ?? 0) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="max_score" class="form-label">Maximum score</label>
        <input id="max_score" name="max_score" type="number" min="0" class="form-control"
            value="{{ old('max_score', $setting->max_score ?? '') }}">
        <div class="form-text">Leave blank for an open-ended range.</div>
    </div>
</div>
