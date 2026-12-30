<div>
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-ink md:text-3xl">Data Karyawan</h1>
            <p class="mt-1.5 text-muted">Kelola data karyawan, kasir, dan store manager.</p>
        </div>
        <a href="{{ route('karyawan.create') }}" class="btn-forest">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-4 w-4" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Tambah karyawan
        </a>
    </div>

    @if (session()->has('message'))
        <div role="status" class="mb-6 rounded-2xl border border-forest/10 bg-mint px-4 py-3 text-sm font-medium text-forest">
            {{ session('message') }}
        </div>
    @endif

    <!-- Filter -->
    <div class="card mb-6 p-4 md:p-5">
        <div class="flex flex-col gap-4 md:flex-row md:items-center">
            <div class="relative flex-1">
                <label for="search-karyawan" class="sr-only">Cari karyawan</label>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input
                    id="search-karyawan"
                    type="text"
                    wire:model.live="search"
                    placeholder="Cari nama atau NIK…"
                    class="input pl-11"
                >
            </div>
            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kelompok">
                @foreach(['' => 'Semua', 'Store Manager' => 'Store Manager', 'Karyawan' => 'Karyawan', 'Kasir' => 'Kasir'] as $value => $label)
                    <button
                        type="button"
                        wire:click="$set('filterKelompok', '{{ $value }}')"
                        aria-pressed="{{ $filterKelompok === $value ? 'true' : 'false' }}"
                        class="chip px-4 py-2 text-sm transition-colors {{ $filterKelompok === $value ? 'bg-forest text-white' : 'bg-mint text-forest hover:bg-mint-2' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-black/5 text-sm">
                <thead class="bg-mint/50">
                    <tr>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-muted">NIK</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-muted">Nama</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-muted">Kelompok</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-muted">Gender</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-muted">Urutan</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-muted">Status</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-muted">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse($employees as $employee)
                        <tr class="transition-colors hover:bg-mint/30">
                            <td class="whitespace-nowrap px-6 py-4 font-medium text-ink">{{ $employee->nik }}</td>
                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-ink">{{ $employee->nama }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-muted">{{ $employee->kelompok }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-muted">{{ $employee->gender === 'P' ? 'Perempuan' : 'Laki-laki' }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-muted">{{ $employee->urutan }}</td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <button
                                    type="button"
                                    wire:click="toggleAktif({{ $employee->id }})"
                                    class="chip {{ $employee->aktif ? 'bg-mint text-forest' : 'bg-red-50 text-red-700' }}"
                                >
                                    {{ $employee->aktif ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <a href="{{ route('karyawan.edit', $employee->id) }}" class="font-semibold text-forest hover:underline">Edit</a>
                                <button
                                    type="button"
                                    wire:click="delete({{ $employee->id }})"
                                    wire:confirm="Yakin hapus karyawan ini?"
                                    class="ml-4 font-semibold text-red-600 hover:underline"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-muted">
                                Belum ada karyawan yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
