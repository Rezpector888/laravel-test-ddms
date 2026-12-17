@php
    $inputClass = 'w-full rounded-lg border border-[#92acc4] bg-[#fdfdfd] px-3 py-2.5 outline-offset-2 focus-visible:outline-2 focus-visible:outline-[#116cba]';
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <div class="flex flex-col gap-2">
        <label for="{{ $prefix }}-code" class="text-sm font-semibold">Kode</label>
        <input id="{{ $prefix }}-code" name="code" type="text" required maxlength="255" autofocus
            aria-describedby="{{ $prefix }}-code-error" class="{{ $inputClass }}">
        <p id="{{ $prefix }}-code-error" data-error-for="code" class="text-sm text-[#a62624]" hidden></p>
    </div>

    <div class="flex flex-col gap-2">
        <label for="{{ $prefix }}-name" class="text-sm font-semibold">Nama peralatan</label>
        <input id="{{ $prefix }}-name" name="name" type="text" required maxlength="255"
            aria-describedby="{{ $prefix }}-name-error" class="{{ $inputClass }}">
        <p id="{{ $prefix }}-name-error" data-error-for="name" class="text-sm text-[#a62624]" hidden></p>
    </div>

    <div class="flex flex-col gap-2">
        <label for="{{ $prefix }}-category" class="text-sm font-semibold">Kategori</label>
        <select id="{{ $prefix }}-category" name="category_id" required aria-describedby="{{ $prefix }}-category-error" class="{{ $inputClass }}">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        <p id="{{ $prefix }}-category-error" data-error-for="category_id" class="text-sm text-[#a62624]" hidden></p>
    </div>

    <div class="flex flex-col gap-2">
        <label for="{{ $prefix }}-status" class="text-sm font-semibold">Status</label>
        <select id="{{ $prefix }}-status" name="is_active" required aria-describedby="{{ $prefix }}-status-error" class="{{ $inputClass }}">
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
        </select>
        <p id="{{ $prefix }}-status-error" data-error-for="is_active" class="text-sm text-[#a62624]" hidden></p>
    </div>
</div>

@if ($categories->isEmpty() && $prefix === 'create-tool')
    <p class="text-sm text-[#405970]">
        Buat <a href="{{ route('categories.index') }}" class="font-semibold text-[#115b9f] underline">kategori</a> sebelum menambah peralatan.
    </p>
@endif

<p data-tool-form-error role="alert" class="text-sm text-[#a62624]" hidden></p>
