   @props(['label','name','type','description', 'value' => ''])

   @if($type === 'textarea')
        <div class="w-full">
            <label for="{{ $name }}" class="label">{{ $label }}</label>
            <textarea name="{{ $name }}" id="{{ $name }}" class="input w-full" placeholder="{{ $description }}" required>{{ old($name, $value) }}</textarea>
            <br>
            @error($name)
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
    @else
<div class="w-full">
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    <input
     type="{{ $type }}"
     name="{{ $name }}"
     id="{{ $name }}"
     class="input w-full"
     value="{{ old($name, $value) }}"
     placeholder="{{ $description }}"
     >
<br>
    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror

</div>
@endif
