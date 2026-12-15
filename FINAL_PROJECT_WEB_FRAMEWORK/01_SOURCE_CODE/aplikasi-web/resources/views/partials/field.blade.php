{{-- usage: @include('partials.field', ['name'=>, 'label'=>, 'type'=>'text', 'value'=>, 'attrs'=>'']) --}}
<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" type="{{ $type ?? 'text' }}" name="{{ $name }}" value="{{ old($name, $value ?? '') }}" {!! $attrs ?? '' !!}
           class="form-control @error($name) is-invalid @enderror">
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
