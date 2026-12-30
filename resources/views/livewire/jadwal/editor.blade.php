<div>
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-ink md:text-3xl">Editor Jadwal: {{ $period->label() }}</h1>
            <div class="mt-2 flex items-center gap-2">
                <span class="text-sm text-muted">Status</span>
                <span class="chip {{ $period->status === 'final' ? 'bg-mint text-forest' : 'bg-amber/25 text-amber-dark' }}">
                    {{ $period->status === 'final' ? 'Final' : 'Draft' }}
                </span>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('jadwal.request', $period->id) }}" class="btn-outline">Kelola request</a>
            @if($period->status === 'draft')
                <button type="button" wire:click="requestGenerate" class="btn-amber">Generate jadwal</button>
                <button type="button" wire:click="publish" class="btn-forest">Finalkan</button>
            @else
                <button type="button" wire:click="unpublish" class="btn-outline">Jadikan draft</button>
            @endif
            <a href="{{ route('jadwal.pdf', $period->id) }}" target="_blank" class="btn-forest">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 19h16"/></svg>
                Unduh PDF
            </a>
        </div>
    </div>

    @if (session()->has('message'))
        <div role="status" class="mb-4 rounded-2xl border border-forest/10 bg-mint px-4 py-3 text-sm font-medium text-forest">
            {{ session('message') }}
        </div>
    @endif

    @if (count($warnings) > 0)
        <div role="alert" class="mb-4 rounded-2xl border border-amber/40 bg-amber/15 px-4 py-3 text-sm text-amber-dark">
            <p class="font-bold">Peringatan</p>
            <ul class="mt-1.5 list-inside list-disc space-y-1">
                @foreach($warnings as $warning)
                    <li>{{ $warning }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($confirmGenerate)
        <div role="alertdialog" aria-label="Konfirmasi generate ulang" class="mb-4 rounded-2xl border border-amber/50 bg-amber/15 px-4 py-4 text-sm text-ink">
            <p class="font-semibold">Generate ulang akan menghapus semua perubahan manual. Lanjutkan?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="generate" class="btn-amber">Ya, generate</button>
                <button type="button" wire:click="cancelGenerate" class="btn-outline">Batal</button>
            </div>
        </div>
    @endif

    <!-- Legenda -->
    <div class="mb-4 flex flex-wrap items-center gap-2 text-xs text-muted">
        <span class="mr-1 font-semibold text-ink">Legenda</span>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-1"><span class="h-3 w-3 rounded" style="background:#d0421b"></span>OFF</span>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-1"><span class="h-3 w-3 rounded border border-black/10" style="background:#ffff00"></span>Ngosek</span>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-1"><span class="h-3 w-3 rounded" style="background:#92d050"></span>GC</span>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-1"><span class="h-3 w-3 rounded" style="background:#00b0f0"></span>REQ</span>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-1"><span class="h-3 w-3 rounded" style="background:#bfbfbf"></span>Bersihkan limbah samping</span>
    </div>

    <!-- Grid jadwal -->
    <div class="card overflow-x-auto">
        <table class="min-w-full border-collapse text-xs">
            <thead>
                <tr class="text-ink">
                    <th rowspan="2" scope="col" class="sticky left-0 z-30 w-10 min-w-10 border border-black/20 bg-white px-2 py-1.5 text-center font-bold">NO</th>
                    <th rowspan="2" scope="col" class="sticky left-10 z-30 w-44 min-w-44 border border-black/20 bg-white px-2 py-1.5 text-center font-bold">NAMA</th>
                    <th rowspan="2" scope="col" class="sticky left-[216px] z-30 w-16 min-w-16 border border-black/20 bg-white px-2 py-1.5 text-center font-bold">NIK</th>
                    @foreach($days as $day => $info)
                        <th scope="col" class="min-w-9 border border-black/20 bg-white px-1 py-1 text-center font-bold lowercase">{{ $info['name'] }}</th>
                    @endforeach
                    <th rowspan="2" class="w-2 min-w-2 border-0 bg-transparent p-0" aria-hidden="true"></th>
                    <th colspan="4" scope="col" class="border border-black/20 bg-white px-1 py-1.5 text-center font-bold">KETERANGAN MASUK</th>
                </tr>
                <tr class="text-ink">
                    @foreach($days as $day => $info)
                        <th scope="col" class="border border-black/20 bg-white px-1 py-1 text-center font-bold">
                            <div>{{ $day }}</div>
                            @if($period->status === 'draft')
                                <button
                                    type="button"
                                    wire:click="toggleGcDate({{ $day }})"
                                    aria-label="{{ in_array($day, $gcDates) ? 'Hapus' : 'Set' }} GC tanggal {{ $day }}"
                                    class="mt-0.5 block w-full rounded text-[9px] font-semibold leading-tight {{ in_array($day, $gcDates) ? 'bg-[#92d050] text-ink' : 'text-muted hover:bg-mint hover:text-forest' }}"
                                >gc</button>
                            @elseif(in_array($day, $gcDates))
                                <div class="mt-0.5 text-[9px] font-bold text-forest">gc</div>
                            @endif
                        </th>
                    @endforeach
                    <th class="border-0 bg-transparent"></th>
                    <th scope="col" class="border border-black/20 bg-white px-1 py-1 text-center font-bold">M</th>
                    <th scope="col" class="border border-black/20 bg-white px-1 py-1 text-center font-bold">C</th>
                    <th scope="col" class="border border-black/20 bg-white px-1 py-1 text-center font-bold">OFF</th>
                    <th scope="col" class="border border-black/20 bg-white px-1 py-1 text-center font-bold">HK</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; $lastKelompok = null; @endphp
                @foreach($employees as $employee)
                    @if($lastKelompok !== $employee->kelompok)
                        <tr>
                            <td class="sticky left-0 z-20 border border-black/20 bg-white"></td>
                            <td class="sticky left-10 z-20 border border-black/20 bg-white"></td>
                            <td class="sticky left-[216px] z-20 border border-black/20 bg-white"></td>
                            <td colspan="{{ count($days) }}" class="border border-black/20 bg-white px-3 py-1.5 text-center font-bold uppercase tracking-wide text-ink">
                                {{ $employee->kelompok }}
                            </td>
                            <td class="w-2 border-0 bg-transparent p-0" aria-hidden="true"></td>
                            <td colspan="4" class="border border-black/20 bg-white"></td>
                        </tr>
                        @php $lastKelompok = $employee->kelompok; @endphp
                    @endif
                    <tr>
                        <td class="sticky left-0 z-20 w-10 min-w-10 border border-black/20 bg-white px-2 py-1.5 text-center text-ink">{{ $no++ }}</td>
                        <td class="sticky left-10 z-20 w-44 min-w-44 border border-black/20 bg-white px-2 py-1.5 font-semibold uppercase text-ink">{{ $employee->nama }}</td>
                        <td class="sticky left-[216px] z-20 w-16 min-w-16 border border-black/20 bg-white px-2 py-1.5 text-center font-semibold text-ink">{{ $employee->nik }}</td>
                        @foreach($days as $day => $info)
                            @php
                                $entry = $this->getEntryFor($employee->id, $day);
                                $isActive = $activeCell && $activeCell['employee_id'] == $employee->id && $activeCell['day'] == $day;
                            @endphp
                            <td class="relative border border-black/20 p-0 text-center">
                                <button
                                    type="button"
                                    wire:click="openCell({{ $employee->id }}, {{ $day }})"
                                    aria-label="Ubah sel {{ $employee->nama }} tanggal {{ $day }}"
                                    class="block h-full min-h-6 w-full cursor-pointer px-1 py-1 text-center font-bold lowercase text-ink hover:ring-2 hover:ring-inset hover:ring-forest/40"
                                >
                                    @if($entry)
                                        @php
                                            $style = '';
                                            $textStyle = 'color:#000;';
                                            if ($entry->type === 'off' || $entry->type === 'cuti') {
                                                $style = 'background:#d0421b;';
                                                $textStyle = $entry->type === 'off' && $entry->is_request ? 'color:#00b0f0;' : 'color:#fff;';
                                            } elseif ($entry->is_request) {
                                                $style = 'background:#00b0f0;';
                                                $textStyle = 'color:#000;';
                                            } elseif ($entry->task === 'gc') {
                                                $style = 'background:#92d050;';
                                            } elseif ($entry->task === 'ngosek') {
                                                $style = 'background:#ffff00;';
                                            } elseif ($entry->task === 'limbah') {
                                                $style = 'background:#bfbfbf;';
                                            }
                                        @endphp
                                        <span class="block h-full w-full px-1 py-1 lowercase" style="{{ $style }} {{ $textStyle }}">{{ $entry->type }}</span>
                                    @endif
                                </button>

                                @if($isActive && $period->status === 'draft')
                                    <div class="absolute left-0 top-full z-40 mt-1 w-40 rounded-2xl border border-black/10 bg-white p-2.5 text-left shadow-xl">
                                        <p class="mb-1.5 text-[11px] font-bold text-muted">Ubah shift</p>
                                        <div class="flex flex-col gap-1">
                                            <button type="button" wire:click="setCellType({{ $employee->id }}, {{ $day }}, 'm')" class="rounded-lg bg-blue-500 px-2 py-1 text-xs font-semibold text-white hover:bg-blue-600">M (Pagi)</button>
                                            <button type="button" wire:click="setCellType({{ $employee->id }}, {{ $day }}, 'c')" class="rounded-lg bg-emerald-500 px-2 py-1 text-xs font-semibold text-white hover:bg-emerald-600">C (Siang)</button>
                                            <button type="button" wire:click="setCellType({{ $employee->id }}, {{ $day }}, 'off')" class="rounded-lg bg-[#d0421b] px-2 py-1 text-xs font-semibold text-white hover:opacity-90">OFF</button>
                                            <button type="button" wire:click="setCellType({{ $employee->id }}, {{ $day }}, 'cuti')" class="rounded-lg bg-purple-500 px-2 py-1 text-xs font-semibold text-white hover:bg-purple-600">CUTI</button>
                                        </div>
                                        <p class="mb-1.5 mt-2.5 text-[11px] font-bold text-muted">Tugas</p>
                                        <div class="flex flex-col gap-1">
                                            <button type="button" wire:click="setCellTask({{ $employee->id }}, {{ $day }}, 'ngosek')" class="rounded-lg bg-[#ffff00] px-2 py-1 text-xs font-semibold text-ink hover:opacity-90">Ngosek</button>
                                            <button type="button" wire:click="setCellTask({{ $employee->id }}, {{ $day }}, 'gc')" class="rounded-lg bg-[#92d050] px-2 py-1 text-xs font-semibold text-ink hover:opacity-90">GC</button>
                                            <button type="button" wire:click="setCellTask({{ $employee->id }}, {{ $day }}, 'limbah')" class="rounded-lg bg-[#bfbfbf] px-2 py-1 text-xs font-semibold text-ink hover:opacity-90">Bersihkan Limbah</button>
                                            <button type="button" wire:click="setCellTask({{ $employee->id }}, {{ $day }}, '')" class="rounded-lg bg-mint px-2 py-1 text-xs font-semibold text-forest hover:bg-mint-2">Hapus tugas</button>
                                        </div>
                                        <button type="button" wire:click="closeCell" class="mt-2 w-full rounded-lg bg-forest px-2 py-1 text-xs font-semibold text-white hover:bg-forest-dark">Tutup</button>
                                    </div>
                                @endif
                            </td>
                        @endforeach
                        @php $recap = $recaps[$employee->id] ?? ['M' => 0, 'C' => 0, 'OFF' => 0, 'CUTI' => 0, 'HK' => 0]; @endphp
                        <td class="w-2 border-0 bg-transparent p-0" aria-hidden="true"></td>
                        <td class="border border-black/20 bg-white px-1 py-1.5 text-center font-bold text-ink">{{ $recap['M'] }}</td>
                        <td class="border border-black/20 bg-white px-1 py-1.5 text-center font-bold text-ink">{{ $recap['C'] }}</td>
                        <td class="border border-black/20 bg-white px-1 py-1.5 text-center font-bold text-ink">{{ $recap['OFF'] }}</td>
                        <td class="border border-black/20 bg-white px-1 py-1.5 text-center font-bold text-ink">{{ $recap['HK'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
