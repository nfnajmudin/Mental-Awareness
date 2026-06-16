<div class="mb-3">
    <label for="category" class="form-label">Category</label>
    <select id="category" name="category" class="form-select" required>
        @foreach($categories as $value => $label)
            <option value="{{ $value }}" @selected(old('category', $recommendation->category ?? '') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label for="severity" class="form-label">Severity</label>
    <select id="severity" name="severity" class="form-select" required>
        @foreach($severities as $severity)
            <option value="{{ $severity }}" @selected(old('severity', $recommendation->severity ?? '') === $severity)>{{ $severity }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label for="recommendation" class="form-label">Recommendation text</label>
    <textarea id="recommendation" name="recommendation" rows="6" class="form-control"
        required>{{ old('recommendation', $recommendation->recommendation ?? '') }}</textarea>
</div>
