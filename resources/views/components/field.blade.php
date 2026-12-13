{{--
  Labelled form control with inline validation error.
  <x-field name="email" :label="__('...')" type="email" required />
  <x-field as="textarea" name="msg" ... />    <x-field as="select" name="topic" :options="[...]" ... />
  Extra attributes (required, maxlength, dir, placeholder...) are forwarded to the control.
--}}
@props(['label', 'name', 'as' => 'input', 'type' => 'text', 'value' => null, 'options' => []])
@php
    $error = $errors->first($name);
    $current = old($name, $value);
@endphp
<label @class(['field', 'field--error' => $error])>
    <span>{{ $label }}</span>
    @if($as === 'textarea')
        <textarea name="{{ $name }}" {{ $attributes }}>{{ $current }}</textarea>
    @elseif($as === 'select')
        <select name="{{ $name }}" {{ $attributes }}>
            @foreach($options as $option)
                <option value="{{ $option }}" @selected($current === $option)>{{ $option }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" {{ $attributes }}>
    @endif
    @if($error)<em class="field-err">{{ $error }}</em>@endif
</label>
