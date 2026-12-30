<x-layouts.authenticated>
    @php
        $currentPeriod = \App\Models\Period::where('bulan', now()->month)
            ->where('tahun', now()->year)
            ->first();
    @endphp

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-ink md:text-3xl">Dashboard</h1>
        <p class="mt-1.5 text-muted">Selamat datang. Berikut ringkasan jadwal toko.</p>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        <div class="card p-6">
            <span class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-mint text-forest">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                    <path d="M16 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9.5 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM21 19v-1a4 4 0 0 0-3-3.87M16 4.13a3.5 3.5 0 0 1 0 6.74"/>
                </svg>
            </span>
            <p class="text-3xl font-bold text-ink">{{ \App\Models\Employee::where('aktif', true)->count() }}</p>
            <p class="mt-1 text-sm text-muted">Karyawan aktif</p>
            <a href="/karyawan" class="btn-ghost mt-4 -ml-3">Kelola karyawan</a>
        </div>

        <div class="card p-6">
            <span class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-mint text-forest">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                    <path d="M3 4h18v17H3zM3 9h18M8 2v4M16 2v4"/>
                </svg>
            </span>
            <p class="text-3xl font-bold text-ink">{{ \App\Models\Period::count() }}</p>
            <p class="mt-1 text-sm text-muted">Total periode</p>
            <a href="/periode" class="btn-ghost mt-4 -ml-3">Lihat periode</a>
        </div>

        <div class="card p-6">
            <span class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-mint text-forest">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                    <path d="M12 8v4l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
            </span>
            <p class="text-sm font-semibold text-muted">Jadwal bulan ini</p>
            @if($currentPeriod)
                <p class="mt-1 text-xl font-bold text-ink">{{ $currentPeriod->label() }}</p>
                <span class="chip mt-2 {{ $currentPeriod->status === 'final' ? 'bg-mint text-forest' : 'bg-amber/25 text-amber-dark' }}">
                    {{ $currentPeriod->status === 'final' ? 'Final' : 'Draft' }}
                </span>
                <div><a href="/jadwal/{{ $currentPeriod->id }}" class="btn-ghost mt-4 -ml-3">Buka editor</a></div>
            @else
                <p class="mt-1 text-sm text-muted">Belum ada jadwal bulan ini.</p>
                <div><a href="/periode" class="btn-ghost mt-4 -ml-3">Buat jadwal</a></div>
            @endif
        </div>
    </div>

    <div class="card mt-8 p-6 md:p-8">
        <h2 class="text-lg font-bold text-ink">Panduan singkat</h2>
        <ol class="mt-4 space-y-3 text-sm text-muted">
            @foreach([
                'Pastikan data karyawan sudah lengkap dan benar.',
                'Buat periode untuk bulan yang akan dijadwalkan.',
                'Input request karyawan (maksimal 3 per orang) dan cuti.',
                'Tandai tanggal GC jika ada.',
                'Klik Generate Jadwal untuk mengisi pagi, siang, dan libur otomatis.',
                'Periksa peringatan dan sesuaikan sel manual bila perlu.',
                'Finalkan jadwal lalu unduh PDF.',
            ] as $step)
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-mint text-xs font-bold text-forest">{{ $loop->iteration }}</span>
                    <span>{{ $step }}</span>
                </li>
            @endforeach
        </ol>
    </div>
</x-layouts.authenticated>
