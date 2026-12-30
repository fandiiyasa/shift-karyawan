<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-ink md:text-3xl">Periode Jadwal</h1>
        <p class="mt-1.5 text-muted">Buat periode bulanan lalu susun jadwalnya.</p>
    </div>

    @if (session()->has('message'))
        <div role="status" class="mb-6 rounded-2xl border border-forest/10 bg-mint px-4 py-3 text-sm font-medium text-forest">
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form buat periode -->
    <div class="card mb-8 p-5 md:p-6">
        <h2 class="text-base font-bold text-ink">Buat periode baru</h2>
        <div class="mt-4 flex flex-wrap items-end gap-4">
            <div>
                <label for="bulan" class="label">Bulan</label>
                <select id="bulan" wire:model="bulan" class="input w-40">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}">{{ \Carbon\Carbon::create(2000, $i, 1)->locale('id')->translatedFormat('F') }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label for="tahun" class="label">Tahun</label>
                <input id="tahun" type="number" wire:model="tahun" class="input w-28" min="2020" max="2100">
            </div>
            <button type="button" wire:click="createPeriod" class="btn-amber">
                Buat periode
            </button>
        </div>
    </div>

    <!-- List periode -->
    <div class="card overflow-hidden">
        <div class="border-b border-black/5 px-5 py-4 md:px-6">
            <h2 class="text-base font-bold text-ink">Daftar periode</h2>
        </div>

        @forelse($periods as $period)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-black/5 px-5 py-4 last:border-b-0 md:px-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-mint text-forest">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" class="h-5 w-5" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="17" rx="3"/><path d="M3 9h18M8 2v4M16 2v4"/>
                        </svg>
                    </span>
                    <div>
                        <p class="font-semibold text-ink">{{ $period->label() }}</p>
                        <p class="mt-0.5 text-xs text-muted">{{ $period->entries_count }} sel terisi</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="chip {{ $period->status === 'final' ? 'bg-mint text-forest' : 'bg-amber/25 text-amber-dark' }}">
                        {{ $period->status === 'final' ? 'Final' : 'Draft' }}
                    </span>
                    <a href="{{ route('jadwal.editor', $period->id) }}" class="btn-forest px-4 py-2">Edit jadwal</a>
                    <button type="button" wire:click="toggleStatus({{ $period->id }})" class="btn-outline px-4 py-2">
                        {{ $period->status === 'draft' ? 'Finalkan' : 'Jadikan draft' }}
                    </button>
                    <button
                        type="button"
                        wire:click="delete({{ $period->id }})"
                        wire:confirm="Yakin hapus periode ini? Semua data jadwal akan terhapus."
                        class="btn px-4 py-2 text-red-600 hover:bg-red-50"
                    >
                        Hapus
                    </button>
                </div>
            </div>
        @empty
            <div class="px-6 py-12 text-center">
                <p class="font-medium text-ink">Belum ada periode</p>
                <p class="mt-1 text-sm text-muted">Buat periode di atas untuk mulai menyusun jadwal.</p>
            </div>
        @endforelse
    </div>
</div>
