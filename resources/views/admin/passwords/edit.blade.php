<x-layouts.app :title="$title">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ $backUrl }}" class="flex items-center justify-center w-9 h-9 rounded-lg
                  bg-slate-100 hover:bg-slate-200
                  text-slate-600 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>

        <h2 class="text-2xl font-bold text-slate-800">
            {{ $title }}
        </h2>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 max-w-2xl">
        <div class="card-body p-8">

            <div class="mb-6 p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Akun Tujuan
                </p>
                <p class="font-semibold text-slate-800 mt-1">{{ $user->nama }}</p>
                <p class="text-sm text-slate-500 mt-1">
                    {{ $user->email }} - {{ ucfirst($user->role) }}
                </p>
            </div>

            <form action="{{ $action }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                        Password Baru <span class="text-red-500">*</span>
                    </label>
                    <input type="password"
                        name="password"
                        id="password"
                        placeholder="Masukkan password baru..."
                        autocomplete="new-password"
                        class="w-full px-4 py-2 rounded-lg border-2 border-slate-300
                               focus:border-primary focus:outline-none
                               @error('password') border-red-500 @enderror"
                        required>
                    @error('password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                        Konfirmasi Password Baru <span class="text-red-500">*</span>
                    </label>
                    <input type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        placeholder="Ulangi password baru..."
                        autocomplete="new-password"
                        class="w-full px-4 py-2 rounded-lg border-2 border-slate-300
                               focus:border-primary focus:outline-none
                               @error('password_confirmation') border-red-500 @enderror"
                        required>
                    @error('password_confirmation')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5
                               bg-primary hover:bg-primary/90
                               text-white rounded-xl text-sm font-semibold transition">
                        <i class="fas fa-save"></i>
                        Simpan Password
                    </button>

                    <a href="{{ $backUrl }}"
                        class="inline-flex items-center gap-2 px-6 py-2.5
                               bg-slate-100 hover:bg-slate-200
                               text-slate-600 rounded-xl text-sm font-semibold transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-layouts.app>
