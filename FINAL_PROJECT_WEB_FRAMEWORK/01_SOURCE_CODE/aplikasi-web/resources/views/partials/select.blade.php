{{-- usage: @include('partials.select', ['name'=>, 'label'=>, 'options'=>[value=>label], 'value'=>, 'blank'=>null]) --}}
<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" class="form-select @error($name) is-invalid @enderror">
        @isset($blank)<option value="">{{ $blank }}</option>@endisset
        @foreach ($options as $k => $v)
            <option value="{{ $k }}" @selected((string) old($name, $value ?? '') === (string) $k)>{{ $v }}</option>
        @endforeach
    </select>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
