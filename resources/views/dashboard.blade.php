@extends('layouts.workspace')

@section('title', ($adminArea ?? false) ? 'Area admin' : 'Dashboard')

@section('content')
    <main class="mx-auto flex max-w-5xl flex-col gap-5 px-4 py-6 sm:px-6 sm:py-9">
        @if ($adminArea ?? false)
            <div class="flex flex-col gap-2">
                <h1 class="text-2xl font-extrabold sm:text-3xl">Area admin</h1>
                <p class="text-sm text-[#405970]">Halaman ini hanya dapat diakses oleh akun admin.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="self-start text-sm font-semibold text-[#115b9f] underline underline-offset-4">Kembali ke dashboard</a>
        @else
            <h1 class="text-2xl font-extrabold sm:text-3xl">Dashboard</h1>
            <section aria-labelledby="account-heading" class="max-w-xl overflow-hidden rounded-xl border border-[#a8d2ed] bg-[#fefefe]">
                <h2 id="account-heading" class="border-b border-[#c5d9eb] bg-[#daecfa] px-4 py-3 text-base font-bold sm:px-5">{{ auth()->user()->name }}</h2>
                <dl class="grid gap-4 p-4 sm:grid-cols-2 sm:p-5">
                    <div>
                        <dt class="text-sm text-[#405970]">Email</dt>
                        <dd class="mt-1 text-sm font-medium wrap-anywhere">{{ auth()->user()->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-[#405970]">Role</dt>
                        <dd class="mt-1 inline-flex rounded-md bg-[#daecfa] px-2 py-0.5 text-xs font-semibold text-[#115b9f]">{{ auth()->user()->role }}</dd>
                    </div>
                </dl>
            </section>

            @can('access-admin')
                <a href="{{ route('admin') }}" class="self-start rounded-lg bg-[#166dbe] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#115b9f] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#116cba]">Buka area admin</a>
            @endcan
        @endif
    </main>
@endsection
