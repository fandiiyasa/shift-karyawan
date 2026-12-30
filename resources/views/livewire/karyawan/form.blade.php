<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('karyawan.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest hover:underline">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-4 w-4" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <h1 class="mt-3 text-2xl font-bold text-ink md:text-3xl">{{ $employee ? 'Edit karyawan' : 'Tambah karyawan' }}</h1>
        <p class="mt-1.5 text-muted">{{ $employee ? 'Ubah data karyawan.' : 'Isi data karyawan baru.' }}</p>
    </div>

    <div class="card p-6 md:p-8">
        <form wire:submit="save">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="nik" class="label">NIK</label>
                    <input id="nik" type="text" wire:model="nik" class="input" placeholder="SM001">
                    @error('nik')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="label">Nama</label>
                    <input id="nama" type="text" wire:model="nama" class="input" placeholder="Budi Santoso">
                    @error('nama')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kelompok" class="label">Kelompok</label>
                    <select id="kelompok" wire:model="kelompok" class="input">
                        <option value="Store Manager">Store Manager</option>
                        <option value="Karyawan">Karyawan</option>
                        <option value="Kasir">Kasir</option>
                    </select>
                    @error('kelompok')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="gender" class="label">Jenis kelamin</label>
                    <select id="gender" wire:model="gender" class="input">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                    @error('gender')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="urutan" class="label">Urutan</label>
                    <input id="urutan" type="number" wire:model="urutan" class="input" min="1">
                    @error('urutan')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <span class="label">Status</span>
                    <label class="mt-2.5 flex items-center gap-2 text-sm text-ink">
                        <input type="checkbox" wire:model="aktif" class="h-4 w-4 rounded border-black/20 text-forest focus:ring-forest">
                        Aktif
                    </label>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <button type="submit" class="btn-forest" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="save">Simpan</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
                <a href="{{ route('karyawan.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
