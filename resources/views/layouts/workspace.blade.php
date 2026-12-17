<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title') · DDMS</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @fonts('inter')
    </head>
    <body class="min-h-dvh bg-[#eef6fc] font-(family-name:--font-inter) text-[#081e41] scheme-light @yield('body-layout')">
        @section('workspace-navigation')
            @auth
                <header class="border-b-[3px] border-[#116cba] bg-[#daecfa]">
                    <div class="mx-auto grid max-w-5xl grid-cols-[1fr_auto] items-center gap-x-4 gap-y-2 px-4 pt-3 sm:min-h-[69px] sm:grid-cols-[auto_1fr_auto] sm:gap-x-8 sm:px-6 sm:py-0">
                        <x-ddms-brand />

                        <nav aria-label="Navigasi utama" class="col-span-2 row-start-2 flex h-10 min-w-0 items-stretch gap-4 overflow-x-auto sm:col-span-1 sm:col-start-2 sm:row-start-1 sm:h-full sm:gap-5">
                            @foreach (['dashboard' => 'Dashboard', 'categories.index' => 'Kategori', 'tools.index' => 'Peralatan'] as $navRoute => $navLabel)
                                <a href="{{ route($navRoute) }}"
                                    @if (request()->routeIs($navRoute)) aria-current="page" @endif
                                    class="inline-flex shrink-0 items-center border-b-2 border-transparent px-1 text-sm font-semibold hover:text-[#115b9f] focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#116cba] aria-[current=page]:border-[#116cba] aria-[current=page]:text-[#115b9f]">
                                    {{ $navLabel }}
                                </a>
                            @endforeach
                        </nav>

                        <form method="POST" action="{{ route('logout') }}" class="col-start-2 row-start-1 sm:col-start-3">
                            @csrf
                            <button type="submit" class="cursor-pointer rounded-lg border border-[#92acc4] px-3 py-2 text-sm font-semibold hover:bg-[#eef6fc] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#116cba]">Keluar</button>
                        </form>
                    </div>
                </header>
            @endauth
        @show

        @yield('content')
    </body>
</html>
