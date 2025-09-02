@props(['label', 'name', 'type' => 'text', 'value' => '', 'placeholder' => '', 'required' => false])

<div class="mb-3">
    <label for="{{ $name }}">
        {{ $label }} @if($required) <span class="text-danger">*</span> @endif
    </label>
    <input 
        type="{{ $type }}" 
        name="{{ $name }}" 
        id="{{ $name }}"
        class="form-control" 
        value="{{ old($name, $value) }}" 
        placeholder="{{ $placeholder }}" 
        autocomplete="off"
    >
    <span class="text-danger error-text {{ $name }}_error"></span>
</div>
