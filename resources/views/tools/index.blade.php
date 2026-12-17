@extends('layouts.workspace')

@section('title', 'Peralatan')

@section('content')
    <main data-tools-catalog data-list-url="{{ route('tools.data') }}"
        class="mx-auto flex max-w-5xl flex-col gap-5 px-4 py-6 sm:px-6 sm:py-9">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 data-tools-heading tabindex="-1" class="text-2xl font-extrabold sm:text-3xl">Daftar peralatan</h1>

            @can('access-admin')
                <x-form-dialog id="create-tool-dialog" title="Tambah peralatan" submit-label="Simpan peralatan" :action="route('tools.store')">
                    @include('tools.fields', ['prefix' => 'create-tool'])
                </x-form-dialog>
            @endcan
        </div>

        <p data-tools-notice role="status" class="rounded-lg border border-[#a8d2ed] bg-[#daecfa] px-4 py-2.5 text-sm text-[#115b9f]" hidden></p>

        <section aria-label="Daftar peralatan" class="overflow-hidden rounded-xl border border-[#a8d2ed] bg-[#fefefe]">
            <div data-tools-state class="p-5 text-sm text-[#405970]">
                <p data-tools-state-text role="status">Memuat daftar peralatan…</p>
                <button type="button" data-tools-retry class="mt-3 cursor-pointer font-semibold text-[#115b9f] underline underline-offset-4" hidden>Coba lagi</button>
            </div>

            <div data-tools-results hidden>
                @php
                    $columns = Illuminate\Support\Facades\Gate::allows('access-admin')
                        ? 'sm:grid-cols-[minmax(0,0.8fr)_minmax(0,1.5fr)_minmax(0,1fr)_5rem_5rem]'
                        : 'sm:grid-cols-[minmax(0,0.8fr)_minmax(0,1.5fr)_minmax(0,1fr)_5rem]';
                @endphp

                <div aria-hidden="true" class="hidden gap-4 border-b border-[#c5d9eb] bg-[#daecfa] px-5 py-3 text-sm font-semibold sm:grid {{ $columns }}">
                    <span>Kode</span>
                    <span>Nama</span>
                    <span>Kategori</span>
                    <span>Status</span>
                    @can('access-admin')
                        <span class="text-right">Aksi</span>
                    @endcan
                </div>

                <ul data-tools-list role="list" class="divide-y divide-[#c5d9eb]"></ul>
            </div>

            <noscript><p class="px-5 pb-5 text-sm text-[#405970]">Aktifkan JavaScript untuk memuat daftar peralatan.</p></noscript>
        </section>

        <template data-tools-row>
            <li class="grid grid-cols-2 items-start gap-4 px-4 py-3 text-sm sm:items-center sm:px-5 {{ $columns }}">
                <div class="flex min-w-0 flex-col gap-1">
                    <span class="text-xs text-[#405970] sm:sr-only">Kode</span>
                    <span data-tool-code class="font-medium wrap-anywhere tabular-nums"></span>
                </div>
                <div class="flex min-w-0 flex-col gap-1">
                    <span class="text-xs text-[#405970] sm:sr-only">Nama</span>
                    <span data-tool-name class="font-semibold wrap-anywhere"></span>
                </div>
                <div class="flex min-w-0 flex-col gap-1">
                    <span class="text-xs text-[#405970] sm:sr-only">Kategori</span>
                    <span data-tool-category class="wrap-anywhere text-[#405970]"></span>
                </div>
                <div class="flex flex-col items-start gap-1">
                    <span class="text-xs text-[#405970] sm:sr-only">Status</span>
                    <span data-tool-status class="rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700 data-[active=true]:bg-[#daecfa] data-[active=true]:text-[#115b9f]"></span>
                </div>
                @can('access-admin')
                    <div class="col-span-2 flex justify-end gap-1.5 border-t border-[#c5d9eb] pt-2.5 sm:col-span-1 sm:border-0 sm:pt-0">
                        <button type="button" data-tool-action="edit" aria-haspopup="dialog" aria-controls="edit-tool-dialog"
                            class="inline-flex size-9 cursor-pointer items-center justify-center rounded-lg border border-[#92acc4] text-[#115b9f] hover:bg-[#eef6fc] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#116cba]">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 5 4 4M4 20l5-1L21 7l-4-4L5 15l-1 5Z" />
                            </svg>
                        </button>
                        <button type="button" data-tool-action="delete" aria-haspopup="dialog" aria-controls="delete-tool-dialog"
                            class="inline-flex size-9 cursor-pointer items-center justify-center rounded-lg border border-red-200 text-red-700 hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18M9 6V3h6v3M5 6l1 14h12l1-14M10 10v6m4-6v6" />
                            </svg>
                        </button>
                    </div>
                @endcan
            </li>
        </template>

        @can('access-admin')
            <x-form-dialog id="edit-tool-dialog" title="Edit peralatan" submit-label="Simpan perubahan" method="PUT"
                :action="route('tools.update', ['tool' => '__tool__'])" :show-trigger="false">
                @include('tools.fields', ['prefix' => 'edit-tool'])
            </x-form-dialog>

            <x-form-dialog id="delete-tool-dialog" title="Hapus peralatan?" submit-label="Hapus peralatan" method="DELETE"
                :action="route('tools.destroy', ['tool' => '__tool__'])" :show-trigger="false" :destructive="true">
                <p class="text-sm leading-relaxed wrap-anywhere text-[#405970]">
                    Peralatan <strong data-delete-tool-name></strong> akan dihapus dari daftar.
                </p>
                <p data-tool-form-error role="alert" class="text-sm text-[#a62624]" hidden></p>
            </x-form-dialog>
        @endcan
    </main>
@endsection
