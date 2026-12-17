@php
    $fieldErrors = $errors->getBag($errorBag);
    $name = $fieldErrors->any() ? old('name') : $category?->name;
    $description = $fieldErrors->any() ? old('description') : $category?->description;
    $inputClass = 'rounded-lg border border-[#92acc4] bg-[#fdfdfd] px-3 py-2.5 outline-offset-2 focus-visible:outline-2 focus-visible:outline-[#116cba]';
@endphp

<div class="flex flex-col gap-2">
    <label for="{{ $fieldPrefix }}-name" class="text-sm font-semibold">Nama kategori</label>
    <input id="{{ $fieldPrefix }}-name" name="name" type="text" required maxlength="255" value="{{ is_string($name) ? $name : '' }}"
        @if (! $fieldErrors->has('description') || $fieldErrors->has('name')) autofocus @endif
        @error('name', $errorBag) aria-invalid="true" aria-describedby="{{ $fieldPrefix }}-name-error" @enderror
        class="{{ $inputClass }}">
    @error('name', $errorBag)
        <p id="{{ $fieldPrefix }}-name-error" class="text-sm text-[#a62624]">{{ $message }}</p>
    @enderror
</div>

<div class="flex flex-col gap-2">
    <label for="{{ $fieldPrefix }}-description" class="text-sm font-semibold">Deskripsi <span class="font-normal text-[#405970]">(opsional)</span></label>
    <textarea id="{{ $fieldPrefix }}-description" name="description" rows="4" maxlength="16000"
        @if ($fieldErrors->has('description') && ! $fieldErrors->has('name')) autofocus @endif
        @error('description', $errorBag) aria-invalid="true" aria-describedby="{{ $fieldPrefix }}-description-error" @enderror
        class="resize-y {{ $inputClass }}">{{ is_string($description) ? $description : '' }}</textarea>
    @error('description', $errorBag)
        <p id="{{ $fieldPrefix }}-description-error" class="text-sm text-[#a62624]">{{ $message }}</p>
    @enderror
</div>
