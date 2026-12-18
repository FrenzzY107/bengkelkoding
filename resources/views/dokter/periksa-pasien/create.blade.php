<x-layouts.app title="Periksa Pasien">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('periksa-pasien.index') }}"
            class="inline-flex items-center justify-center w-9 h-9
                   rounded-lg bg-slate-100 text-slate-500
                   hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>

        <h2 class="text-2xl font-bold text-slate-800">
            Periksa Pasien
        </h2>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
        <div class="card-body p-8">

            {{-- Pesan Error --}}
            @if ($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-700 rounded-lg p-4 mb-5">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('periksa-pasien.store') }}" method="POST">
                @csrf

                <input type="hidden" name="id_daftar_poli" value="{{ $id }}">

                {{-- Pilih Obat --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Pilih Obat
                        </span>
                    </label>

                    <select id="select-obat"
                        class="select select-bordered w-full rounded-lg border-2 px-4">

                        <option value="">-- Pilih Obat --</option>

                        @foreach ($obats as $obat)
                            <option value="{{ $obat->id }}"
                                data-nama="{{ $obat->nama_obat }}"
                                data-harga="{{ $obat->harga }}"
                                data-stok="{{ $obat->stok }}">

                                {{ $obat->nama_obat }}
                                - Rp{{ number_format($obat->harga, 0, ',', '.') }}
                                (Stok: {{ $obat->stok }})

                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Jumlah Obat --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Jumlah Obat
                        </span>
                    </label>

                    <div class="flex gap-3">

                        <input type="number"
                            id="jumlah-obat"
                            min="1"
                            step="1"
                            value="1"
                            class="input input-bordered w-full rounded-lg border-2 px-4">

                        <button type="button"
                            id="tambah-obat"
                            class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg px-6">

                            <i class="fas fa-plus"></i>
                            Tambah

                        </button>
                    </div>

                    <p id="info-stok" class="text-sm text-slate-500 mt-2">
                        Pilih obat untuk melihat stok tersedia.
                    </p>

                    <p id="error-stok" class="text-sm text-red-600 mt-2 hidden"></p>
                </div>

                {{-- Obat Terpilih --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Obat Terpilih
                        </span>
                    </label>

                    <ul id="obat-terpilih"
                        class="flex flex-col gap-2 mb-2 min-h-[48px]">
                    </ul>

                    <input type="hidden"
                        name="obat_json"
                        id="obat_json"
                        value="[]">
                </div>

                {{-- Total Biaya Obat --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Total Biaya Obat
                        </span>
                    </label>

                    <div id="total-harga"
                        class="input input-bordered w-full rounded-lg flex items-center bg-slate-50 text-slate-700 font-bold">

                        Rp 0

                    </div>
                </div>

                {{-- Biaya Jasa Dokter --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Biaya Pemeriksaan Dokter
                        </span>
                    </label>

                    <div class="input input-bordered w-full rounded-lg flex items-center bg-slate-50 text-slate-700 font-bold">

                        Rp 150.000

                    </div>
                </div>

                {{-- Total Biaya Pemeriksaan --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Total Biaya Pemeriksaan
                        </span>
                    </label>

                    <div id="total-biaya"
                        class="input input-bordered w-full rounded-lg flex items-center bg-green-50 text-green-700 font-bold">

                        Rp 150.000

                    </div>
                </div>

                {{-- Catatan --}}
                <div class="form-control mb-8">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Catatan
                            <span class="text-slate-400 font-normal">
                                (Opsional)
                            </span>
                        </span>
                    </label>

                    <textarea name="catatan"
                        id="catatan"
                        rows="4"
                        placeholder="Masukkan catatan..."
                        class="textarea textarea-bordered w-full border-2 px-4 py-2 rounded-lg resize-none">{{ old('catatan') }}</textarea>
                </div>

                {{-- Buttons --}}
                <div class="flex gap-3">

                    <button type="submit"
                        class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg px-6">

                        <i class="fas fa-save"></i>
                        Simpan

                    </button>

                    <a href="{{ route('periksa-pasien.index') }}"
                        class="btn btn-ghost bg-slate-100 hover:bg-slate-200 text-slate-500 rounded-lg px-6">

                        Batal

                    </a>

                </div>

            </form>
        </div>
    </div>

    <script>
        const selectObat = document.getElementById('select-obat');
        const jumlahObat = document.getElementById('jumlah-obat');
        const tambahObat = document.getElementById('tambah-obat');
        const listObat = document.getElementById('obat-terpilih');
        const inputObatJson = document.getElementById('obat_json');
        const totalHargaEl = document.getElementById('total-harga');
        const totalBiayaEl = document.getElementById('total-biaya');
        const infoStok = document.getElementById('info-stok');
        const errorStok = document.getElementById('error-stok');

        const biayaJasa = 150000;

        let daftarObat = [];

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function tampilkanError(pesan) {
            errorStok.textContent = pesan;
            errorStok.classList.remove('hidden');
        }

        function hapusError() {
            errorStok.textContent = '';
            errorStok.classList.add('hidden');
        }

        // Menampilkan informasi stok ketika obat dipilih
        selectObat.addEventListener('change', () => {

            hapusError();

            const option = selectObat.options[selectObat.selectedIndex];

            if (!option.value) {
                infoStok.textContent =
                    'Pilih obat untuk melihat stok tersedia.';

                jumlahObat.removeAttribute('max');
                return;
            }

            const stok = Number(option.dataset.stok);

            infoStok.textContent = `Stok tersedia: ${stok} unit`;

            jumlahObat.max = stok;
            jumlahObat.value = 1;
        });

        // Menambahkan obat ke daftar resep
        tambahObat.addEventListener('click', () => {

            hapusError();

            const option = selectObat.options[selectObat.selectedIndex];

            const id = option.value;
            const nama = option.dataset.nama;
            const harga = Number(option.dataset.harga);
            const stok = Number(option.dataset.stok);
            const jumlah = Number(jumlahObat.value);

            if (!id) {
                tampilkanError('Silakan pilih obat terlebih dahulu.');
                return;
            }

            if (!Number.isInteger(jumlah) || jumlah < 1) {
                tampilkanError('Jumlah obat minimal 1 unit dan harus bilangan bulat.');
                return;
            }

            // Memeriksa apakah obat sudah ada dalam daftar
            const obatLama = daftarObat.find(o => o.id === id);

            const totalJumlah = obatLama
                ? obatLama.jumlah + jumlah
                : jumlah;

            // Validasi stok
            if (totalJumlah > stok) {
                tampilkanError(
                    `Stok ${nama} tidak mencukupi. Stok tersedia: ${stok} unit.`
                );
                return;
            }

            if (obatLama) {

                obatLama.jumlah = totalJumlah;

            } else {

                daftarObat.push({
                    id: id,
                    nama: nama,
                    harga: harga,
                    stok: stok,
                    jumlah: jumlah
                });

            }

            renderObat();

            selectObat.selectedIndex = 0;
            jumlahObat.value = 1;
            jumlahObat.removeAttribute('max');

            infoStok.textContent =
                'Pilih obat untuk melihat stok tersedia.';
        });

        // Menampilkan daftar obat dan menghitung total biaya
        function renderObat() {

            listObat.innerHTML = '';

            let total = 0;

            if (daftarObat.length === 0) {
                const kosong = document.createElement('li');

                kosong.className = 'text-sm text-slate-400 py-3';
                kosong.textContent = 'Belum ada obat yang dipilih.';

                listObat.appendChild(kosong);
            }

            daftarObat.forEach((obat, index) => {

                const subtotal = obat.harga * obat.jumlah;

                total += subtotal;

                const item = document.createElement('li');

                item.className =
                    'flex items-center justify-between gap-3 px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700';

                const informasi = document.createElement('div');

                const namaObat = document.createElement('p');
                namaObat.className = 'font-semibold text-slate-800';
                namaObat.textContent = obat.nama;

                const detail = document.createElement('p');
                detail.className = 'text-xs text-slate-500 mt-1';
                detail.textContent =
                    `${obat.jumlah} unit × ${formatRupiah(obat.harga)}`;

                const hargaTotal = document.createElement('p');
                hargaTotal.className = 'font-semibold text-green-600 mt-1';
                hargaTotal.textContent =
                    `Subtotal: ${formatRupiah(subtotal)}`;

                informasi.appendChild(namaObat);
                informasi.appendChild(detail);
                informasi.appendChild(hargaTotal);

                const tombolHapus = document.createElement('button');

                tombolHapus.type = 'button';

                tombolHapus.className =
                    'btn btn-sm bg-red-500 hover:bg-red-600 text-white border-none rounded-lg px-3';

                tombolHapus.innerHTML = '<i class="fas fa-trash"></i>';

                tombolHapus.setAttribute('aria-label', 'Hapus obat');

                tombolHapus.addEventListener('click', () => {
                    hapusObat(index);
                });

                item.appendChild(informasi);
                item.appendChild(tombolHapus);

                listObat.appendChild(item);
            });

            // Total biaya obat
            totalHargaEl.textContent = formatRupiah(total);

            // Total biaya obat ditambah jasa dokter
            totalBiayaEl.textContent = formatRupiah(total + biayaJasa);

            // Mengirim ID dan jumlah obat ke controller
            inputObatJson.value = JSON.stringify(
                daftarObat.map(obat => ({
                    id: Number(obat.id),
                    jumlah: obat.jumlah
                }))
            );
        }

        // Menghapus obat dari daftar resep
        function hapusObat(index) {

            daftarObat.splice(index, 1);

            hapusError();

            renderObat();
        }

        // Menampilkan kondisi awal
        renderObat();
    </script>

</x-layouts.app>
