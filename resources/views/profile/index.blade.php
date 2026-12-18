<x-layouts.app title="Profil Saya">

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Profil Saya
        </h1>

        <p class="text-gray-500 mt-1">
            Lihat informasi akun dan ubah password Anda.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ================= INFORMASI PROFIL ================= --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body">

                <div class="flex items-center gap-4 mb-4">

                    <div class="w-16 h-16 rounded-full bg-primary text-primary-content flex items-center justify-center">
                        <i class="fas fa-user text-2xl"></i>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold text-slate-800">
                            {{ $user->nama }}
                        </h2>

                        <span class="badge badge-primary mt-1">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                </div>

                <div class="divider"></div>

                <h2 class="card-title mb-4">
                    <i class="fas fa-address-card"></i>
                    Informasi Profil
                </h2>

                {{-- Nama Lengkap --}}
                <div class="form-control mb-3">
                    <label class="label">
                        <span class="label-text font-semibold">
                            Nama Lengkap
                        </span>
                    </label>

                    <input
                        type="text"
                        value="{{ $user->nama }}"
                        class="input input-bordered w-full bg-slate-50"
                        readonly
                    >
                </div>

                {{-- Email --}}
                <div class="form-control mb-3">
                    <label class="label">
                        <span class="label-text font-semibold">
                            Email
                        </span>
                    </label>

                    <input
                        type="email"
                        value="{{ $user->email }}"
                        class="input input-bordered w-full bg-slate-50"
                        readonly
                    >
                </div>

                {{-- Nomor HP --}}
                <div class="form-control mb-3">
                    <label class="label">
                        <span class="label-text font-semibold">
                            Nomor HP
                        </span>
                    </label>

                    <input
                        type="text"
                        value="{{ $user->no_hp ?? '-' }}"
                        class="input input-bordered w-full bg-slate-50"
                        readonly
                    >
                </div>

                {{-- Alamat --}}
                <div class="form-control mb-3">
                    <label class="label">
                        <span class="label-text font-semibold">
                            Alamat
                        </span>
                    </label>

                    <textarea
                        class="textarea textarea-bordered w-full bg-slate-50 resize-none"
                        rows="3"
                        readonly
                    >{{ $user->alamat ?? '-' }}</textarea>
                </div>

                {{-- Role --}}
                <div class="form-control mb-3">
                    <label class="label">
                        <span class="label-text font-semibold">
                            Role
                        </span>
                    </label>

                    <input
                        type="text"
                        value="{{ ucfirst($user->role) }}"
                        class="input input-bordered w-full bg-slate-50"
                        readonly
                    >
                </div>

                {{-- KHUSUS PASIEN --}}
                @if ($user->role === 'pasien')

                    <div class="form-control mb-3">
                        <label class="label">
                            <span class="label-text font-semibold">
                                Nomor Rekam Medis
                            </span>
                        </label>

                        <input
                            type="text"
                            value="{{ $user->no_rm ?? '-' }}"
                            class="input input-bordered w-full bg-slate-50"
                            readonly
                        >
                    </div>

                @endif

                {{-- KHUSUS DOKTER --}}
                @if ($user->role === 'dokter')

                    <div class="form-control mb-3">
                        <label class="label">
                            <span class="label-text font-semibold">
                                Poli
                            </span>
                        </label>

                        <input
                            type="text"
                            value="{{ $user->poli?->nama_poli ?? '-' }}"
                            class="input input-bordered w-full bg-slate-50"
                            readonly
                        >
                    </div>

                @endif

            </div>
        </div>


        {{-- ================= UBAH PASSWORD ================= --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 h-fit">
            <div class="card-body">

                <h2 class="card-title text-slate-800">
                    <i class="fas fa-lock text-primary"></i>
                    Ubah Password
                </h2>

                <p class="text-sm text-gray-500 mb-4">
                    Gunakan password baru yang aman untuk akun Anda.
                </p>

                <form
                    action="{{ route('profile.password.update') }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')

                    {{-- PASSWORD LAMA --}}
                    <div class="form-control mb-4">

                        <label for="current_password" class="label">
                            <span class="label-text font-semibold">
                                Password Lama
                                <span class="text-red-500">*</span>
                            </span>
                        </label>

                        <div class="relative">

                            <input
                                type="password"
                                name="current_password"
                                id="current_password"
                                autocomplete="current-password"
                                placeholder="Masukkan password lama"
                                class="input input-bordered w-full pr-12
                                @error('current_password') input-error @enderror"
                                required
                            >

                            <button
                                type="button"
                                class="absolute right-4 top-1/2 -translate-y-1/2 z-10 text-gray-500 hover:text-primary"
                                onclick="togglePassword('current_password', this)"
                                aria-label="Tampilkan atau sembunyikan password lama"
                            >
                                <i class="fas fa-eye"></i>
                            </button>

                        </div>

                        @error('current_password')
                            <p class="text-error text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- PASSWORD BARU --}}
                    <div class="form-control mb-4">

                        <label for="password" class="label">
                            <span class="label-text font-semibold">
                                Password Baru
                                <span class="text-red-500">*</span>
                            </span>
                        </label>

                        <div class="relative">

                            <input
                                type="password"
                                name="password"
                                id="password"
                                autocomplete="new-password"
                                placeholder="Masukkan password baru"
                                minlength="6"
                                class="input input-bordered w-full pr-12
                                @error('password') input-error @enderror"
                                required
                            >

                            <button
                                type="button"
                                class="absolute right-4 top-1/2 -translate-y-1/2 z-10 text-gray-500 hover:text-primary"
                                onclick="togglePassword('password', this)"
                                aria-label="Tampilkan atau sembunyikan password baru"
                            >
                                <i class="fas fa-eye"></i>
                            </button>

                        </div>

                        @error('password')
                            <p class="text-error text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="text-xs text-gray-500 mt-2">
                            Password minimal 6 karakter dan harus berbeda dari password lama.
                        </p>

                    </div>


                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="form-control mb-6">

                        <label for="password_confirmation" class="label">
                            <span class="label-text font-semibold">
                                Konfirmasi Password Baru
                                <span class="text-red-500">*</span>
                            </span>
                        </label>

                        <div class="relative">

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                autocomplete="new-password"
                                placeholder="Ulangi password baru"
                                minlength="6"
                                class="input input-bordered w-full pr-12
                                @error('password_confirmation') input-error @enderror"
                                required
                            >

                            <button
                                type="button"
                                class="absolute right-4 top-1/2 -translate-y-1/2 z-10 text-gray-500 hover:text-primary"
                                onclick="togglePassword('password_confirmation', this)"
                                aria-label="Tampilkan atau sembunyikan konfirmasi password"
                            >
                                <i class="fas fa-eye"></i>
                            </button>

                        </div>

                        @error('password_confirmation')
                            <p class="text-error text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- TOMBOL SIMPAN --}}
                    <button
                        type="submit"
                        class="btn btn-primary w-full rounded-lg"
                    >
                        <i class="fas fa-save"></i>
                        Simpan Password
                    </button>

                </form>

            </div>
        </div>

    </div>


    {{-- ================= JAVASCRIPT ================= --}}
    <script>
        function togglePassword(id, button) {

            const input = document.getElementById(id);
            const icon = button.querySelector('i');

            if (input.type === 'password') {

                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');

            } else {

                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');

            }
        }
    </script>

</x-layouts.app>