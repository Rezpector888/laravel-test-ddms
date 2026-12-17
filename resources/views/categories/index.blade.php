@extends('layouts.workspace')

@section('title', 'Kategori')

@section('content')
    <main class="mx-auto flex max-w-5xl flex-col gap-5 px-4 py-6 sm:px-6 sm:py-9">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-extrabold sm:text-3xl">Daftar kategori</h1>

            @can('access-admin')
                <x-form-dialog id="create-category-dialog" title="Tambah kategori" submit-label="Simpan kategori"
                    :action="route('categories.store')" :reopen="$errors->getBag('createCategory')->any()">
                    @include('categories.fields', ['category' => null, 'fieldPrefix' => 'category', 'errorBag' => 'createCategory'])
                </x-form-dialog>
            @endcan
        </div>

        @foreach (['createdCategoryName' => 'ditambahkan', 'updatedCategoryName' => 'diperbarui', 'deletedCategoryName' => 'dihapus'] as $statusKey => $statusAction)
            @if (session()->has($statusKey))
                <p role="status" class="rounded-lg border border-[#a8d2ed] bg-[#daecfa] px-4 py-2.5 text-sm text-[#115b9f]">
                    Kategori “{{ session($statusKey) }}” berhasil {{ $statusAction }}.
                </p>
            @endif
        @endforeach

        <div class="overflow-hidden rounded-xl border border-[#a8d2ed] bg-[#fefefe]">
            @if ($categories->isNotEmpty())
                <table aria-label="Daftar kategori" class="w-full table-fixed text-left text-sm">
                    <thead class="border-b border-[#c5d9eb] bg-[#daecfa]">
                        <tr>
                            <th scope="col" class="w-2/5 px-4 py-3 font-semibold sm:w-1/3 sm:px-6">Nama</th>
                            <th scope="col" class="px-4 py-3 font-semibold sm:px-6">Deskripsi</th>
                            @can('access-admin')
                                <th scope="col" class="w-24 px-2 py-3 text-right font-semibold sm:w-28 sm:px-4">Aksi</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#c5d9eb]">
                        @foreach ($categories as $category)
                            <tr>
                                <th scope="row" class="px-3 py-3 align-top font-semibold wrap-anywhere sm:px-6">{{ $category->name }}</th>
                                <td class="px-3 py-3 align-top leading-relaxed wrap-anywhere whitespace-pre-line text-[#405970] sm:px-6">{{ $category->description }}</td>

                                @can('access-admin')
                                    <td class="px-2 py-3 align-top sm:px-4">
                                        @php
                                            $editDialogId = 'edit-category-'.$category->id;
                                            $editErrorBag = 'updateCategory-'.$category->id;
                                        @endphp

                                        <div class="flex justify-end gap-1.5">
                                            <x-form-dialog :id="$editDialogId" title="Edit kategori" submit-label="Simpan perubahan" method="PUT"
                                                :action="route('categories.update', $category)" :trigger-label="'Edit kategori '.$category->name"
                                                :reopen="$errors->getBag($editErrorBag)->any()">
                                                <x-slot:trigger>
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="m15 5 4 4M4 20l5-1L21 7l-4-4L5 15l-1 5Z" />
                                                    </svg>
                                                </x-slot:trigger>

                                                @include('categories.fields', ['category' => $category, 'fieldPrefix' => $editDialogId, 'errorBag' => $editErrorBag])
                                            </x-form-dialog>

                                            <x-form-dialog :id="'delete-category-'.$category->id" title="Hapus kategori?" submit-label="Hapus kategori" method="DELETE"
                                                :action="route('categories.destroy', $category)" :trigger-label="'Hapus kategori '.$category->name" :destructive="true">
                                                <x-slot:trigger>
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M3 6h18M9 6V3h6v3M5 6l1 14h12l1-14M10 10v6m4-6v6" />
                                                    </svg>
                                                </x-slot:trigger>

                                                <p class="text-sm leading-relaxed wrap-anywhere text-[#405970]">Kategori <strong>{{ $category->name }}</strong> akan dihapus dari daftar.</p>
                                            </x-form-dialog>
                                        </div>
                                    </td>
                                @endcan
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @else
                <p class="p-5 text-sm text-[#405970]">Belum ada kategori.</p>
            @endif
        </div>
    </main>
@endsection
