<x-layouts.app title="Profile">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Profile
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Kelola informasi akun dan ubah password Anda.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">
                    Informasi Akun
                </h3>

                <dl class="space-y-4 text-sm">
                    <div>
                        <dt class="font-semibold text-slate-500">Nama</dt>
                        <dd class="text-slate-800 mt-1">{{ $user->nama }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold text-slate-500">Email</dt>
                        <dd class="text-slate-800 mt-1">{{ $user->email }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold text-slate-500">Role</dt>
                        <dd class="mt-1">
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                {{ ucfirst($user->role) }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="lg:col-span-2 card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body p-6 md:p-8">
                <h3 class="text-lg font-bold text-slate-800">
                    Ganti Password
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Password baru minimal 8 karakter.
                </p>

                <form action="{{ route('profile.password.update') }}" method="POST" class="mt-6">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <input type="password"
                            name="current_password"
                            id="current_password"
                            placeholder="Masukkan password lama..."
                            autocomplete="current-password"
                            class="w-full px-4 py-2 rounded-lg border-2 border-slate-300
                                   focus:border-primary focus:outline-none
                                   @error('current_password') border-red-500 @enderror"
                            required>
                        @error('current_password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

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

                    <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5
                               bg-primary hover:bg-primary/90
                               text-white rounded-xl text-sm font-semibold transition">
                        <i class="fas fa-key"></i>
                        Simpan Password
                    </button>
                </form>
            </div>
        </div>

    </div>

</x-layouts.app>
