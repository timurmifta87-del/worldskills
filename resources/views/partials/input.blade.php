{{-- Поле формы: $name, $label, $id, [$type, $value, $placeholder, $col] --}}
<div class="{{ $col ?? 'col-12 col-lg-4' }} mb-3">
    <label for="{{ $id }}">{{ $label }}</label>
    <input type="{{ $type ?? 'text' }}"
           class="form-control @error($name) is-invalid @enderror"
           id="{{ $id }}" name="{{ $name }}"
           placeholder="{{ $placeholder ?? '' }}"
           @if(($type ?? '') === 'number') step="any" @endif
           value="{{ old($name, $value ?? '') }}">
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
