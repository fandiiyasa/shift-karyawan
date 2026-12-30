<div class="min-h-screen lg:grid lg:grid-cols-2">
    <!-- Panel brand -->
    <div class="relative hidden overflow-hidden bg-forest p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-mint text-forest">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="17" rx="3"/>
                    <path d="M3 9h18M8 2v4M16 2v4"/>
                </svg>
            </span>
            <span class="text-lg font-bold">Jadwal Shift</span>
        </div>

        <div class="max-w-md">
            <p class="mb-4 text-sm font-semibold text-mint">Penyusun jadwal toko</p>
            <h1 class="text-4xl font-bold leading-tight">Susun jadwal sebulan dalam hitungan menit.</h1>
            <p class="mt-4 text-mint/80">Request karyawan, OFF merata, rekap otomatis, siap diekspor ke PDF.</p>
        </div>

        <div class="flex gap-2" aria-hidden="true">
            <span class="h-2 w-14 rounded-full bg-amber"></span>
            <span class="h-2 w-8 rounded-full bg-mint/50"></span>
            <span class="h-2 w-8 rounded-full bg-mint/30"></span>
        </div>
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-white/5"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-16 h-80 w-80 rounded-full bg-white/5"></div>
    </div>

    <!-- Panel form -->
    <div class="flex min-h-screen items-center justify-center p-6">
        <div class="w-full max-w-md">
            <div class="mb-8 lg:hidden">
                <span class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-forest text-mint">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="17" rx="3"/>
                        <path d="M3 9h18M8 2v4M16 2v4"/>
                    </svg>
                </span>
                <h1 class="text-2xl font-bold text-ink">Jadwal Shift</h1>
            </div>

            <h2 class="text-2xl font-bold text-ink">Masuk sebagai Store Manager</h2>
            <p class="mt-1.5 text-sm text-muted">Gunakan akun yang sudah terdaftar.</p>

            <form wire:submit="login" class="card mt-8 p-8">
                <div class="mb-5">
                    <label for="email" class="label">Email</label>
                    <input
                        type="email"
                        id="email"
                        wire:model="email"
                        autocomplete="email"
                        class="input"
                        placeholder="admin@toko.com"
                    >
                    @error('email')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="password" class="label">Kata sandi</label>
                    <input
                        type="password"
                        id="password"
                        wire:model="password"
                        autocomplete="current-password"
                        class="input"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="flex items-center gap-2 text-sm text-ink">
                        <input type="checkbox" wire:model="remember" class="h-4 w-4 rounded border-black/20 text-forest focus:ring-forest">
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn-amber w-full" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="login">Masuk</span>
                    <span wire:loading wire:target="login">Memproses…</span>
                </button>
            </form>
        </div>
    </div>
</div>
