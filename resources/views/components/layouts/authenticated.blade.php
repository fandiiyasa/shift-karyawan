<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Jadwal Shift Karyawan' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream">
    <div class="flex min-h-screen">
        <!-- Sidebar desktop -->
        <aside class="hidden md:flex w-64 shrink-0 flex-col bg-forest text-white">
            <div class="p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-mint text-forest">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="17" rx="3"/>
                            <path d="M3 9h18M8 2v4M16 2v4"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-base font-bold leading-tight">Jadwal Shift</p>
                        <p class="text-xs text-mint/80">Store Manager</p>
                    </div>
                </div>
            </div>

            <nav class="mt-2 flex-1 px-3 space-y-1" aria-label="Navigasi utama">
                @php
                    $navItems = [
                        ['href' => '/dashboard', 'label' => 'Dashboard', 'active' => request()->is('dashboard'), 'icon' => 'M3 11.5 12 4l9 7.5M5 10v9a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1v-9'],
                        ['href' => '/karyawan', 'label' => 'Data Karyawan', 'active' => request()->is('karyawan*'), 'icon' => 'M16 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9.5 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM21 19v-1a4 4 0 0 0-3-3.87M16 4.13a3.5 3.5 0 0 1 0 6.74'],
                        ['href' => '/periode', 'label' => 'Periode Jadwal', 'active' => request()->is('periode*') || request()->is('jadwal*'), 'icon' => 'M3 4h18v17H3zM3 9h18M8 2v4M16 2v4'],
                    ];
                @endphp
                @foreach($navItems as $item)
                    <a href="{{ $item['href'] }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-2.5 text-sm font-medium transition-colors {{ $item['active'] ? 'bg-mint text-forest' : 'text-mint/80 hover:bg-white/10 hover:text-white' }}"
                       @if($item['active']) aria-current="page" @endif>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                            <path d="{{ $item['icon'] }}"/>
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <form action="/logout" method="POST" class="p-3">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-2xl px-4 py-2.5 text-sm font-medium text-mint/80 hover:bg-white/10 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                    </svg>
                    Logout
                </button>
            </form>
        </aside>

        <!-- Header + nav mobile -->
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="bg-forest px-4 pt-4 pb-3 text-white md:hidden">
                <div class="flex items-center justify-between">
                    <p class="text-base font-bold">Jadwal Shift</p>
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="rounded-full bg-white/10 px-3 py-1 text-xs font-medium">Logout</button>
                    </form>
                </div>
                <nav class="mt-3 flex gap-2 overflow-x-auto" aria-label="Navigasi utama">
                    @foreach($navItems as $item)
                        <a href="{{ $item['href'] }}"
                           class="whitespace-nowrap rounded-full px-4 py-1.5 text-sm font-medium {{ $item['active'] ? 'bg-mint text-forest' : 'bg-white/10 text-mint' }}"
                           @if($item['active']) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </header>

            <main class="flex-1 p-4 md:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
