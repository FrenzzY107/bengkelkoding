<x-layouts.app title="Pendaftaran Periksa">

    {{-- ================= HEADER ================= --}}
    <div class="bg-gradient-to-r from-indigo-700 to-blue-600 rounded-2xl p-6 mb-6 text-white shadow-md">

        <div class="flex items-center justify-between gap-4">

            <div>

                <p class="text-indigo-200 text-sm mb-2">
                    SISTEM INFORMASI POLIKLINIK
                </p>

                <h1 class="text-3xl font-bold mb-2">
                    Pendaftaran Pemeriksaan
                </h1>

                <p class="text-indigo-100">
                    Pilih poli, dokter, dan tanggal pemeriksaan Anda.
                </p>

            </div>

            <div class="hidden md:block">
                <i class="fas fa-calendar-plus text-7xl text-white/30"></i>
            </div>

        </div>

    </div>


    {{-- ================= NOTIFIKASI ERROR ================= --}}
    @if ($errors->any())

        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">

            <div class="flex items-center gap-3 mb-2">

                <i class="fas fa-circle-exclamation text-red-600"></i>

                <h3 class="font-semibold text-red-700">
                    Pendaftaran belum berhasil
                </h3>

            </div>

            <ul class="list-disc pl-6 text-sm text-red-600">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- ================= FORM PENDAFTARAN ================= --}}
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

            <div class="mb-6">

                <h2 class="text-xl font-bold text-slate-800">

                    <i class="fas fa-file-medical text-indigo-600 mr-2"></i>
                    Form Pendaftaran

                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Lengkapi data pemeriksaan di bawah ini.
                </p>

            </div>


            <form
                action="{{ route('pasien.daftar.submit') }}"
                method="POST"
                id="formPendaftaran"
            >

                @csrf


                {{-- NAMA PASIEN --}}
                <div class="mb-5">

                    <label for="namaPasien"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Nama Pasien

                    </label>

                    <input
                        type="text"
                        id="namaPasien"
                        value="{{ $user->nama }}"
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 text-slate-600"
                        readonly
                    >

                </div>


                {{-- NOMOR REKAM MEDIS --}}
                <div class="mb-5">

                    <label for="nomorRM"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Nomor Rekam Medis

                    </label>

                    <input
                        type="text"
                        id="nomorRM"
                        value="{{ $user->no_rm ?? '-' }}"
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 text-slate-600"
                        readonly
                    >

                </div>


                {{-- PILIH POLI --}}
                <div class="mb-5">

                    <label for="poliSelect"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Pilih Poli
                        <span class="text-red-500">*</span>

                    </label>

                    <select
                        name="id_poli"
                        id="poliSelect"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        required
                    >

                        <option value="">
                            -- Pilih Poli --
                        </option>

                        @foreach ($polis as $poli)

                            <option
                                value="{{ $poli->id }}"
                                @selected(old('id_poli') == $poli->id)
                            >
                                {{ $poli->nama_poli }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- PILIH JADWAL DOKTER --}}
                <div class="mb-5">

                    <label for="jadwalSelect"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Pilih Dokter dan Jadwal
                        <span class="text-red-500">*</span>

                    </label>

                    <select
                        name="id_jadwal"
                        id="jadwalSelect"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-100"
                        required
                    >

                        <option value="">
                            -- Pilih Jadwal Dokter --
                        </option>

                        @foreach ($jadwals as $jadwal)

                            @if ($jadwal->dokter)

                                <option
                                    value="{{ $jadwal->id }}"
                                    data-poli="{{ $jadwal->dokter->id_poli }}"
                                    data-hari="{{ strtolower(trim($jadwal->hari)) }}"
                                    data-dokter="{{ $jadwal->dokter->nama }}"
                                    data-mulai="{{ substr($jadwal->jam_mulai, 0, 5) }}"
                                    data-selesai="{{ substr($jadwal->jam_selesai, 0, 5) }}"
                                    @selected(old('id_jadwal') == $jadwal->id)
                                >

                                    {{ $jadwal->dokter->nama }}
                                    -
                                    {{ $jadwal->hari }}
                                    ({{ substr($jadwal->jam_mulai, 0, 5) }}
                                    -
                                    {{ substr($jadwal->jam_selesai, 0, 5) }} WIB)

                                </option>

                            @endif

                        @endforeach

                    </select>

                    <p id="jadwalInfo"
                        class="text-xs text-slate-500 mt-2">

                        Silakan pilih poli terlebih dahulu.

                    </p>

                </div>


                {{-- INFORMASI JADWAL TERPILIH --}}
                <div
                    id="informasiDokter"
                    class="hidden bg-indigo-50 border border-indigo-200 rounded-xl p-5 mb-5"
                >

                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 bg-indigo-600 rounded-xl flex items-center justify-center shrink-0">

                            <i class="fas fa-user-doctor text-white text-2xl"></i>

                        </div>

                        <div>

                            <h3
                                id="namaDokter"
                                class="font-bold text-indigo-800"
                            ></h3>

                            <p
                                id="namaPoli"
                                class="text-sm text-indigo-600 mt-1"
                            ></p>

                            <p
                                id="jadwalDokter"
                                class="text-sm text-indigo-600 mt-1"
                            ></p>

                        </div>

                    </div>

                </div>


                {{-- TANGGAL PEMERIKSAAN --}}
                <div class="mb-5">

                    <label for="tanggalPeriksa"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Tanggal Pemeriksaan
                        <span class="text-red-500">*</span>

                    </label>

                    <input
                        type="date"
                        name="tanggal_periksa"
                        id="tanggalPeriksa"
                        min="{{ now('Asia/Jakarta')->toDateString() }}"
                        value="{{ old('tanggal_periksa') }}"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-100"
                        required
                    >

                    <p
                        id="tanggalInfo"
                        class="text-xs text-slate-500 mt-2"
                    >

                        Pilih tanggal sesuai dengan jadwal praktik dokter.

                    </p>

                </div>


                {{-- KELUHAN --}}
                <div class="mb-6">

                    <label for="keluhan"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Keluhan
                        <span class="text-red-500">*</span>

                    </label>

                    <textarea
                        name="keluhan"
                        id="keluhan"
                        rows="5"
                        maxlength="1000"
                        placeholder="Tuliskan keluhan yang Anda rasakan..."
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 resize-none focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        required
                    >{{ old('keluhan') }}</textarea>

                    <div class="flex justify-end mt-1">

                        <span
                            id="jumlahKarakter"
                            class="text-xs text-slate-400"
                        >
                            0 / 1000 karakter
                        </span>

                    </div>

                </div>


                {{-- TOMBOL --}}
                <div class="flex items-center justify-end gap-3 flex-wrap">

                    <a
                        href="{{ route('pasien.dashboard') }}"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-6 py-3 rounded-xl text-sm font-semibold transition"
                    >

                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali

                    </a>

                    <button
                        type="submit"
                        id="btnDaftar"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl text-sm font-semibold transition disabled:opacity-50 disabled:cursor-not-allowed"
                    >

                        <i class="fas fa-calendar-check mr-2"></i>
                        Daftar Pemeriksaan

                    </button>

                </div>

            </form>

        </div>


        {{-- ================= SIDEBAR INFORMASI ================= --}}
        <div class="space-y-6">

            {{-- PROFIL PASIEN --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                <h2 class="text-lg font-bold text-slate-800 mb-5">

                    <i class="fas fa-address-card text-indigo-600 mr-2"></i>
                    Informasi Pasien

                </h2>

                <div class="flex items-center gap-4 mb-5">

                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center shrink-0">

                        <i class="fas fa-user text-indigo-600 text-2xl"></i>

                    </div>

                    <div>

                        <h3 class="font-bold text-slate-800">
                            {{ $user->nama }}
                        </h3>

                        <span class="inline-block bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full mt-2">
                            Pasien
                        </span>

                    </div>

                </div>

                <div class="space-y-4 border-t border-slate-100 pt-4">

                    <div>

                        <p class="text-xs text-slate-400">
                            Nomor Rekam Medis
                        </p>

                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $user->no_rm ?? '-' }}
                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-slate-400">
                            Email
                        </p>

                        <p class="font-semibold text-slate-700 mt-1 break-all">
                            {{ $user->email }}
                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-slate-400">
                            Nomor HP
                        </p>

                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $user->no_hp ?? '-' }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- PANDUAN PENDAFTARAN --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                <h2 class="text-lg font-bold text-slate-800 mb-5">

                    <i class="fas fa-circle-info text-indigo-600 mr-2"></i>
                    Panduan Pendaftaran

                </h2>

                <div class="space-y-5">

                    @foreach ([
                        'Pilih poli tujuan pemeriksaan.',
                        'Pilih dokter dan jadwal praktik.',
                        'Tentukan tanggal pemeriksaan.',
                        'Isi keluhan yang Anda rasakan.',
                        'Klik tombol Daftar Pemeriksaan.',
                        'Lihat nomor antrian di Dashboard Pasien.'
                    ] as $panduan)

                        <div class="flex items-start gap-3">

                            <div class="w-7 h-7 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0">

                                {{ $loop->iteration }}

                            </div>

                            <p class="text-sm text-slate-600 pt-1">
                                {{ $panduan }}
                            </p>

                        </div>

                    @endforeach

                </div>

            </div>


            {{-- CATATAN PENDAFTARAN --}}
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">

                <h3 class="font-bold text-amber-800 mb-3">

                    <i class="fas fa-triangle-exclamation mr-2"></i>
                    Perhatian

                </h3>

                <ul class="list-disc pl-5 text-sm text-amber-700 space-y-2">

                    <li>
                        Tanggal pemeriksaan harus sesuai dengan hari praktik dokter.
                    </li>

                    <li>
                        Pendaftaran tidak dapat dilakukan setelah jam praktik berakhir.
                    </li>

                    <li>
                        Anda hanya dapat mendaftar sekali pada jadwal dan tanggal yang sama.
                    </li>

                    <li>
                        Nomor antrian diberikan otomatis setelah pendaftaran berhasil.
                    </li>

                </ul>

            </div>

        </div>

    </div>


    {{-- ================= JAVASCRIPT ================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const poliSelect = document.getElementById('poliSelect');
            const jadwalSelect = document.getElementById('jadwalSelect');
            const tanggalPeriksa = document.getElementById('tanggalPeriksa');

            const informasiDokter = document.getElementById('informasiDokter');
            const namaDokter = document.getElementById('namaDokter');
            const namaPoli = document.getElementById('namaPoli');
            const jadwalDokter = document.getElementById('jadwalDokter');

            const jadwalInfo = document.getElementById('jadwalInfo');
            const tanggalInfo = document.getElementById('tanggalInfo');

            const keluhan = document.getElementById('keluhan');
            const jumlahKarakter = document.getElementById('jumlahKarakter');

            const form = document.getElementById('formPendaftaran');
            const btnDaftar = document.getElementById('btnDaftar');

            // Menyimpan seluruh pilihan jadwal
            const semuaJadwal = Array.from(
                jadwalSelect.querySelectorAll('option[data-poli]')
            );

            // Menyimpan input lama jika validasi gagal
            const jadwalLama = jadwalSelect.value;
            const tanggalLama = tanggalPeriksa.value;

            // Daftar hari
            const daftarHari = [
                'minggu',
                'senin',
                'selasa',
                'rabu',
                'kamis',
                'jumat',
                'sabtu'
            ];

            // Mengambil tanggal dan jam berdasarkan WIB
            function waktuJakarta() {

                const bagian = new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Asia/Jakarta',
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hourCycle: 'h23'
                }).formatToParts(new Date());

                const data = Object.fromEntries(
                    bagian.map(item => [item.type, item.value])
                );

                return {
                    tanggal: `${data.year}-${data.month}-${data.day}`,
                    jam: `${data.hour}:${data.minute}`
                };

            }


            // ==============================
            // FILTER JADWAL BERDASARKAN POLI
            // ==============================

            function filterJadwal(pilihanLama = '') {

                const poliId = poliSelect.value;

                jadwalSelect.replaceChildren(
                    new Option('-- Pilih Jadwal Dokter --', '')
                );

                informasiDokter.classList.add('hidden');

                tanggalPeriksa.value = '';
                tanggalPeriksa.disabled = true;
                tanggalPeriksa.setCustomValidity('');

                tanggalInfo.textContent =
                    'Pilih jadwal dokter terlebih dahulu.';

                btnDaftar.disabled = true;

                if (!poliId) {

                    jadwalSelect.disabled = true;

                    jadwalInfo.textContent =
                        'Silakan pilih poli terlebih dahulu.';

                    return;
                }

                const jadwalTersedia = semuaJadwal.filter(
                    option => option.dataset.poli === poliId
                );

                jadwalTersedia.forEach(option => {

                    const salinan = option.cloneNode(true);

                    salinan.selected = false;

                    jadwalSelect.appendChild(salinan);

                });

                if (jadwalTersedia.length === 0) {

                    jadwalSelect.disabled = true;

                    jadwalInfo.textContent =
                        'Belum ada jadwal dokter untuk poli ini.';

                    return;
                }

                jadwalSelect.disabled = false;

                jadwalInfo.textContent =
                    `${jadwalTersedia.length} jadwal praktik tersedia.`;

                jadwalSelect.value = jadwalTersedia.some(
                    option => option.value === pilihanLama
                ) ? pilihanLama : '';

            }


            // ==============================
            // INFORMASI DOKTER DAN TANGGAL
            // ==============================

            function tampilkanJadwal(tanggalSebelumnya = '') {

                const pilihan = jadwalSelect.selectedOptions[0];

                tanggalPeriksa.setCustomValidity('');

                if (!pilihan || !pilihan.value) {

                    informasiDokter.classList.add('hidden');

                    tanggalPeriksa.value = '';
                    tanggalPeriksa.disabled = true;

                    tanggalInfo.textContent =
                        'Pilih jadwal dokter terlebih dahulu.';

                    btnDaftar.disabled = true;

                    return;
                }

                const hari = pilihan.dataset.hari;
                const mulai = pilihan.dataset.mulai;
                const selesai = pilihan.dataset.selesai;

                const nomorHari = daftarHari.indexOf(hari);

                if (nomorHari === -1) {

                    tanggalInfo.textContent =
                        'Format hari praktik tidak dikenali.';

                    tanggalPeriksa.disabled = true;
                    btnDaftar.disabled = true;

                    return;
                }

                const namaHari = hari.charAt(0).toUpperCase()
                    + hari.slice(1);

                namaDokter.textContent = pilihan.dataset.dokter;

                namaPoli.textContent =
                    poliSelect.selectedOptions[0].textContent.trim();

                jadwalDokter.textContent =
                    `${namaHari}, ${mulai} - ${selesai} WIB`;

                informasiDokter.classList.remove('hidden');

                // Menghitung tanggal praktik terdekat
                const sekarang = waktuJakarta();

                const tanggal = new Date(
                    sekarang.tanggal + 'T00:00:00Z'
                );

                let selisihHari =
                    (nomorHari - tanggal.getUTCDay() + 7) % 7;

                // Kalau jam praktik hari ini sudah selesai,
                // arahkan ke minggu berikutnya
                if (selisihHari === 0 && sekarang.jam >= selesai) {

                    selisihHari = 7;

                }

                tanggal.setUTCDate(
                    tanggal.getUTCDate() + selisihHari
                );

                const tanggalTerdekat =
                    tanggal.toISOString().slice(0, 10);

                tanggalPeriksa.disabled = false;

                tanggalPeriksa.min = tanggalTerdekat;

                // Hanya mengizinkan interval tujuh hari
                tanggalPeriksa.step = 7;

                tanggalPeriksa.value =
                    tanggalSebelumnya || tanggalTerdekat;

                tanggalInfo.textContent =
                    `Dokter praktik setiap hari ${namaHari}.`;

                btnDaftar.disabled = false;

                validasiTanggal();

            }


            // ==============================
            // VALIDASI TANGGAL
            // ==============================

            function validasiTanggal() {

                tanggalPeriksa.setCustomValidity('');

                const pilihan = jadwalSelect.selectedOptions[0];

                if (!pilihan || !pilihan.value || !tanggalPeriksa.value) {
                    return;
                }

                const tanggal = new Date(
                    tanggalPeriksa.value + 'T00:00:00Z'
                );

                const hariDipilih = daftarHari[tanggal.getUTCDay()];

                const hariPraktik = pilihan.dataset.hari;

                const sekarang = waktuJakarta();

                if (tanggalPeriksa.value < sekarang.tanggal) {

                    tanggalPeriksa.setCustomValidity(
                        'Tanggal pemeriksaan tidak boleh sudah lewat.'
                    );

                } else if (hariDipilih !== hariPraktik) {

                    tanggalPeriksa.setCustomValidity(
                        'Tanggal harus sesuai dengan hari praktik dokter.'
                    );

                } else if (
                    tanggalPeriksa.value === sekarang.tanggal &&
                    sekarang.jam >= pilihan.dataset.selesai
                ) {

                    tanggalPeriksa.setCustomValidity(
                        'Jam praktik dokter sudah selesai.'
                    );

                }

            }


            // ==============================
            // JUMLAH KARAKTER KELUHAN
            // ==============================

            function hitungKarakter() {

                jumlahKarakter.textContent =
                    `${keluhan.value.length} / 1000 karakter`;

            }


            // ==============================
            // EVENT LISTENER
            // ==============================

            poliSelect.addEventListener('change', function () {

                filterJadwal();

            });

            jadwalSelect.addEventListener('change', function () {

                tampilkanJadwal();

            });

            tanggalPeriksa.addEventListener('input', validasiTanggal);

            keluhan.addEventListener('input', hitungKarakter);


            // Mencegah klik tombol berulang kali
            form.addEventListener('submit', function (event) {

                validasiTanggal();

                if (!form.checkValidity()) {

                    event.preventDefault();
                    form.reportValidity();

                    return;
                }

                btnDaftar.disabled = true;

                btnDaftar.innerHTML =
                    '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';

            });


            // ==============================
            // INISIALISASI HALAMAN
            // ==============================

            filterJadwal(jadwalLama);

            if (jadwalSelect.value) {

                tampilkanJadwal(tanggalLama);

            }

            hitungKarakter();

        });
    </script>

</x-layouts.app>