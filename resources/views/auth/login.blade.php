@extends('layouts.workspace')

@section('title', 'Masuk')
@section('body-layout', 'grid grid-rows-[auto_1fr]')

@section('workspace-navigation')
    <header class="flex h-16 items-center border-b-[3px] border-[#116cba] bg-[#daecfa] px-5 sm:h-18 sm:px-8">
        <x-ddms-brand />
    </header>
@endsection

@section('content')
    <main class="grid place-items-center px-4 py-6 sm:px-6 sm:py-8">
        <section class="w-full max-w-md rounded-xl border border-[#a8d2ed] bg-[#fefefe] p-6 sm:p-8" aria-labelledby="login-heading">
            <h1 id="login-heading" class="text-2xl font-extrabold sm:text-3xl">Masuk ke DDMS</h1>
            <p class="mt-2 text-sm/6">Gunakan akun demo admin atau viewer.</p>

            @php
                $inputClasses = 'h-11 w-full rounded-lg border border-[#92acc4] bg-[#fdfdfd] px-3 text-base placeholder:text-[#748ba5] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#116cba]';
            @endphp

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 grid gap-4">
                @csrf

                <div class="grid gap-1.5">
                    <label for="email" class="text-sm font-bold">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@contoh.com" autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="254" required
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        class="{{ $inputClasses }}">
                    @error('email')
                        <p id="email-error" role="alert" class="text-sm text-[#a62624]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-1.5">
                    <label for="password" class="text-sm font-bold">Kata sandi</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="{{ $inputClasses }}">
                    @error('password')
                        <p id="password-error" role="alert" class="text-sm text-[#a62624]">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="mt-1 min-h-11 cursor-pointer rounded-lg bg-[#166dbe] px-4 py-2 text-sm font-bold text-white hover:bg-[#115b9f] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#116cba]">Masuk</button>
            </form>
        </section>
    </main>
@endsection
