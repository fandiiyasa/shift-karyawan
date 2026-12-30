<div>
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-ink md:text-3xl">Kelola Request: {{ $period->label() }}</h1>
            <p class="mt-1.5 text-muted">Input request dan cuti karyawan.</p>
        </div>
        <a href="{{ route('jadwal.editor', $period->id) }}" class="btn-outline">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-4 w-4" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Kembali ke editor
        </a>
    </div>

    @if (session()->has('message'))
        <div role="status" class="mb-4 rounded-2xl border border-forest/10 bg-mint px-4 py-3 text-sm font-medium text-forest">
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div role="alert" class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Form Request -->
        <div class="card p-5 md:p-6">
            <h2 class="text-base font-bold text-ink">Tambah request</h2>
            <form wire:submit="addRequest" class="mt-4">
                <div class="mb-4">
                    <label for="req-karyawan" class="label">Karyawan</label>
                    <select id="req-karyawan" wire:model.live="selectedEmployee" class="input">
                        <option value="">Pilih karyawan</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">
                                {{ $emp->nama }} ({{ $emp->kelompok }}) - {{ $this->getRequestCount($emp->id) }}/3 request
                            </option>
                        @endforeach
                    </select>
                    @error('selectedEmployee') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror

                    @if($selectedEmployee)
                        @php $used = $this->getRequestCount($selectedEmployee); @endphp
                        <div class="mt-2.5">
                            <div class="flex items-center justify-between text-xs text-muted">
                                <span>Kuota request terpakai</span>
                                <span class="font-semibold text-ink">{{ $used }}/3</span>
                            </div>
                            <div class="mt-1 flex gap-1" aria-hidden="true">
                                @for($i = 0; $i < 3; $i++)
                                    <span class="h-1.5 flex-1 rounded-full {{ $i < $used ? 'bg-forest' : 'bg-mint' }}"></span>
                                @endfor
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="req-tanggal" class="label">Tanggal</label>
                        <input
                            id="req-tanggal"
                            type="date"
                            wire:model="tanggal"
                            min="{{ $period->tahun }}-{{ str_pad($period->bulan, 2, '0', STR_PAD_LEFT) }}-01"
                            max="{{ $period->tahun }}-{{ str_pad($period->bulan, 2, '0', STR_PAD_LEFT) }}-{{ $period->daysInMonth() }}"
                            class="input"
                        >
                        @error('tanggal') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="req-jenis" class="label">Jenis</label>
                        <select id="req-jenis" wire:model="jenis" class="input">
                            <option value="off">Libur (OFF)</option>
                            <option value="m">Masuk pagi (M)</option>
                            <option value="c">Masuk siang (C)</option>
                        </select>
                        @error('jenis') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="btn-forest w-full">Tambah request</button>
            </form>

            <div class="mt-6 border-t border-black/5 pt-5">
                <h3 class="mb-3 text-sm font-bold text-ink">Daftar request ({{ $requests->count() }})</h3>
                <div class="max-h-96 space-y-2 overflow-y-auto pr-1">
                    @forelse($requests as $req)
                        <div class="flex items-center justify-between gap-3 rounded-2xl bg-cream px-4 py-3">
                            <div class="text-sm">
                                <p class="font-semibold text-ink">{{ $req->employee->nama }}</p>
                                <p class="mt-0.5 flex items-center gap-1.5 text-xs text-muted">
                                    {{ \Carbon\Carbon::parse($req->tanggal)->translatedFormat('d M Y') }}
                                    <span class="chip bg-mint px-2 py-0.5 text-[10px] text-forest">{{ strtoupper($req->jenis) }}</span>
                                </p>
                            </div>
                            <button type="button" wire:click="deleteRequest({{ $req->id }})" class="text-sm font-semibold text-red-600 hover:underline">
                                Hapus
                            </button>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-muted">Belum ada request.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Form Cuti -->
        <div class="card p-5 md:p-6">
            <h2 class="text-base font-bold text-ink">Tambah cuti</h2>
            <form wire:submit="addLeave" class="mt-4">
                <div class="mb-4">
                    <label for="cuti-karyawan" class="label">Karyawan</label>
                    <select id="cuti-karyawan" wire:model="selectedEmployeeCuti" class="input">
                        <option value="">Pilih karyawan</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->nama }} ({{ $emp->kelompok }})</option>
                        @endforeach
                    </select>
                    @error('selectedEmployeeCuti') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="cuti-tanggal" class="label">Tanggal</label>
                    <input
                        id="cuti-tanggal"
                        type="date"
                        wire:model="tanggalCuti"
                        min="{{ $period->tahun }}-{{ str_pad($period->bulan, 2, '0', STR_PAD_LEFT) }}-01"
                        max="{{ $period->tahun }}-{{ str_pad($period->bulan, 2, '0', STR_PAD_LEFT) }}-{{ $period->daysInMonth() }}"
                        class="input"
                    >
                    @error('tanggalCuti') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-forest w-full">Tambah cuti</button>
            </form>

            <div class="mt-6 border-t border-black/5 pt-5">
                <h3 class="mb-3 text-sm font-bold text-ink">Daftar cuti ({{ $leaves->count() }})</h3>
                <div class="max-h-96 space-y-2 overflow-y-auto pr-1">
                    @forelse($leaves as $leave)
                        <div class="flex items-center justify-between gap-3 rounded-2xl bg-cream px-4 py-3">
                            <div class="text-sm">
                                <p class="font-semibold text-ink">{{ $leave->employee->nama }}</p>
                                <p class="mt-0.5 text-xs text-muted">{{ \Carbon\Carbon::parse($leave->tanggal)->translatedFormat('d M Y') }}</p>
                            </div>
                            <button type="button" wire:click="deleteLeave({{ $leave->id }})" class="text-sm font-semibold text-red-600 hover:underline">
                                Hapus
                            </button>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-muted">Belum ada cuti.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-6 p-4 md:p-5">
        <h2 class="text-sm font-bold text-ink">Aturan request</h2>
        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-muted">
            <li>Maksimal 3 request per karyawan per periode.</li>
            <li>Request libur (OFF) dihitung dalam jatah 4 OFF bulanan.</li>
            <li>Cuti tidak mengurangi kuota request.</li>
            <li>Satu tanggal hanya bisa satu request per karyawan.</li>
            <li>Setelah input selesai, kembali ke editor lalu klik Generate jadwal.</li>
        </ul>
    </div>
</div>
