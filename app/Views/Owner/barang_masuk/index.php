<?php
$barangMasuk = $barangMasuk ?? [];
?>
<?= $this->extend('TemplateOwner'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <!-- ================= HEADER ================= -->
    <div class="d-md-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Barang Masuk</h4>
            <p class="text-muted mb-0">
                Riwayat transaksi barang masuk dan penambahan persediaan Alza Store.
            </p>
        </div>

        <div class="mt-3 mt-md-0">
            <span class="badge bg-light-success text-success fs-3 px-3 py-2">
                <iconify-icon icon="solar:box-add-bold-duotone" class="me-1"></iconify-icon>
                Transaksi Masuk
            </span>
        </div>
    </div>

    <!-- ================= STATISTIK ================= -->
    <div class="row">

        <!-- TOTAL TRANSAKSI -->
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Transaksi</p>
                            <!-- <h4 class="fw-semibold mb-0">156</h4> -->
                            <h4 class="fw-semibold mb-0">
                                <?= number_format($statistik['total_transaksi'] ?? 0, 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">Transaksi barang masuk</small>
                        </div>

                        <div class="bg-light-primary rounded-3 p-3">
                            <iconify-icon icon="solar:document-add-bold-duotone"
                                class="fs-8 text-primary"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOTAL BARANG MASUK -->
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Barang Masuk</p>
                            <!-- <h4 class="fw-semibold mb-0">1.320</h4> -->
                            <h4 class="fw-semibold mb-0">
                                <?= number_format($statistik['total_barang'] ?? 0, 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">Pcs barang</small>
                        </div>

                        <div class="bg-light-success rounded-3 p-3">
                            <iconify-icon icon="solar:box-bold-duotone"
                                class="fs-8 text-success"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TRANSAKSI HARI INI -->
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Transaksi Hari Ini</p>
                            <!-- <h4 class="fw-semibold mb-0">6</h4> -->
                            <h4 class="fw-semibold mb-0">
                                <?= number_format($statistik['transaksi_hari'] ?? 0, 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">Transaksi masuk</small>
                        </div>

                        <div class="bg-light-warning rounded-3 p-3">
                            <iconify-icon icon="solar:calendar-bold-duotone"
                                class="fs-8 text-warning"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TRANSAKSI BULAN INI -->
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Transaksi Bulan Ini</p>
                            <h4 class="fw-semibold mb-0">
                                <?= number_format($statistik['transaksi_bulan'] ?? 0, 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">
                                <?= esc($bulanTahun ?? date('F Y')); ?>
                            </small>
                        </div>

                        <div class="bg-light-danger rounded-3 p-3">
                            <iconify-icon icon="solar:chart-bold-duotone"
                                class="fs-8 text-danger"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ================= FILTER ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title fw-semibold mb-3">
                        Filter Transaksi
                    </h5>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Cari Transaksi</label>
                            <input type="text" class="form-control" id="searchBarangMasuk"
                                placeholder="Kode transaksi, barang, supplier...">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" id="filterKategoriBM">
                                <option value="">Semua Kategori</option>
                                <option value="Elektronik">Elektronik</option>
                                <option value="ATK">ATK</option>
                                <option value="Peralatan">Peralatan</option>
                                <option value="Kebersihan">Kebersihan</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Supplier</label>
                            <select class="form-select" id="filterSupplierBM">
                                <option value="">Semua Supplier</option>

                                <?php
                                $daftarSupplier = array_unique(
                                    array_filter(
                                        array_column($barangMasuk, 'nama_penjahit')
                                    )
                                );

                                sort($daftarSupplier);
                                ?>

                                <?php foreach ($daftarSupplier as $supplier): ?>
                                    <option value="<?= esc($supplier, 'attr'); ?>">
                                        <?= esc($supplier); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-primary w-100"
                                onclick="resetFilterBarangMasuk()">
                                <iconify-icon icon="solar:restart-bold-duotone"
                                    class="me-1"></iconify-icon>
                                Reset
                            </button>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ================= TABEL BARANG MASUK ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="d-md-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">
                                Riwayat Barang Masuk
                            </h5>
                            <p class="text-muted mb-0 fs-3">
                                Daftar transaksi penambahan persediaan
                            </p>
                        </div>

                        <div class="mt-3 mt-md-0">
                            <button type="button" class="btn btn-outline-primary"
                                onclick="cetakBarangMasuk()">
                                <iconify-icon icon="solar:printer-bold-duotone"
                                    class="me-1"></iconify-icon>
                                Cetak Riwayat
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-nowrap mb-0"
                            id="tableBarangMasuk">

                            <thead>
                                <tr>
                                    <th class="ps-0">No</th>
                                    <th>No. Referensi</th>
                                    <th>Tanggal</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Biaya</th>
                                    <th>Supplier</th>
                                    <th>Admin</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>


                            <tbody>

                                <?php if (!empty($barangMasuk)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($barangMasuk as $item): ?>

                                        <tr
                                            data-kategori="<?= esc($item['nama_kategori'] ?? '', 'attr'); ?>"
                                            data-supplier="<?= esc($item['nama_penjahit'] ?? '', 'attr'); ?>">

                                            <td class="ps-0"><?= $no++; ?></td>

                                            <td class="fw-semibold">
                                                <?= esc($item['nomor_referensi']); ?>
                                            </td>

                                            <td>
                                                <?= date('d M Y', strtotime($item['tanggal_masuk'])); ?>
                                            </td>

                                            <td>
                                                <h6 class="mb-0 fw-semibold">
                                                    <?= esc($item['nama_produk']); ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <?= esc($item['kode_sku']); ?>
                                                </small>
                                            </td>

                                            <td>
                                                <span class="badge bg-light-primary text-primary">
                                                    <?= esc($item['nama_kategori'] ?? '-'); ?>
                                                </span>
                                            </td>

                                            <td class="fw-semibold text-success">
                                                <?= number_format((int) $item['jumlah'], 0, ',', '.'); ?>
                                            </td>

                                            <td class="fw-semibold text-success">
                                                Rp <?= number_format((float) $item['total_biaya'], 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                <?= esc($item['nama_penjahit'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <?= esc($item['nama_pengguna'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <button class="btn btn-sm btn-light-primary"
                                                    onclick="lihatDetailBM(this)"

                                                    data-kode="<?= esc($item['nomor_referensi'], 'attr'); ?>"
                                                    data-tanggal="<?= esc(date('d F Y', strtotime($item['tanggal_masuk'])), 'attr'); ?>"
                                                    data-barang="<?= esc($item['nama_produk'], 'attr'); ?>"
                                                    data-kategori="<?= esc($item['nama_kategori'] ?? '-', 'attr'); ?>"
                                                    data-jumlah="<?= esc($item['jumlah'], 'attr'); ?>"
                                                    data-sumber="<?= esc($item['total_biaya'], 'attr'); ?>"
                                                    data-supplier="<?= esc($item['nama_penjahit'] ?? '-', 'attr'); ?>"
                                                    data-admin="<?= esc($item['nama_pengguna'] ?? '-', 'attr'); ?>"
                                                    data-catatan="<?= esc($item['keterangan'] ?? '-', 'attr'); ?>">

                                                    <iconify-icon icon="solar:eye-bold-duotone"></iconify-icon>

                                                </button>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </tbody>

                        </table>

                        <!-- DATA KOSONG -->
                        <div id="dataKosongBM" class="text-center py-5 d-none">
                            <iconify-icon icon="solar:magnifer-bold-duotone"
                                class="fs-8 text-muted"></iconify-icon>
                            <h6 class="mt-2">Data transaksi tidak ditemukan</h6>
                            <p class="text-muted mb-0">
                                Coba ubah kata kunci atau filter pencarian.
                            </p>
                        </div>

                    </div>

                    <!-- ================= PAGINATION ================= -->
                    <div class="d-md-flex align-items-center justify-content-between mt-4">
                        <p class="text-muted mb-2 mb-md-0 fs-3">
                            Menampilkan data transaksi barang masuk
                        </p>

                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Sebelumnya</a>
                                </li>
                                <li class="page-item active">
                                    <a class="page-link" href="#">1</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">2</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">3</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">Selanjutnya</a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ================= FOOTER ================= -->
    <div class="py-4 text-center">
        <p class="mb-0 fs-3 text-muted">
            Alza Store &copy; <?= date('Y'); ?> - Barang Masuk
        </p>
    </div>

</div>

<!-- ================= MODAL DETAIL ================= -->
<div class="modal fade" id="modalDetailBarangMasuk" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-semibold">Detail Barang Masuk</h5>
                    <small class="text-muted" id="detailKodeBM"></small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Tanggal</span>
                    <span class="fw-semibold" id="detailTanggalBM"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Nama Barang</span>
                    <span class="fw-semibold" id="detailBarangBM"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Kategori</span>
                    <span id="detailKategoriBM"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Jumlah Masuk</span>
                    <span class="fw-semibold text-success" id="detailJumlahBM"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Biaya</span>
                    <span id="detailSumberBM"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Supplier</span>
                    <span id="detailSupplierBM"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Admin</span>
                    <span id="detailAdminBM"></span>
                </div>

                <div class="mt-3">
                    <label class="text-muted mb-1">Catatan</label>
                    <p class="mb-0" id="detailCatatanBM"></p>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Tutup
                </button>

                <button type="button" class="btn btn-primary" onclick="cetakDetailBM()">
                    <iconify-icon icon="solar:printer-bold-duotone" class="me-1"></iconify-icon>
                    Cetak
                </button>
            </div>

        </div>
    </div>
</div>

<!-- ================= SCRIPT ================= -->
<script>
    // ================= FILTER & SEARCH =================
    const searchBarangMasuk = document.getElementById('searchBarangMasuk');
    const filterKategoriBM = document.getElementById('filterKategoriBM');
    // const filterSumberBM = document.getElementById('filterSumberBM');
    const filterSupplierBM = document.getElementById('filterSupplierBM');
    const tabelBarangMasuk = document.getElementById('tableBarangMasuk');
    const dataKosongBM = document.getElementById('dataKosongBM');

    function filterBarangMasuk() {
        const keyword = searchBarangMasuk.value.toLowerCase().trim();
        const kategori = filterKategoriBM.value.toLowerCase();
        const supplier = filterSupplierBM.value.toLowerCase();

        const rows = tabelBarangMasuk.querySelectorAll('tbody tr');
        let jumlahTampil = 0;

        rows.forEach(row => {
            const cocokKeyword = row.innerText.toLowerCase().includes(keyword);

            const cocokKategori = !kategori ||
                row.dataset.kategori.toLowerCase() === kategori;

            const cocokSupplier = !supplier ||
                (row.dataset.supplier || '').toLowerCase() === supplier;

            const tampil = cocokKeyword && cocokKategori && cocokSupplier;

            row.style.display = tampil ? '' : 'none';

            if (tampil) {
                jumlahTampil++;
            }
        });

        dataKosongBM.classList.toggle('d-none', jumlahTampil > 0);
    }

    searchBarangMasuk.addEventListener('input', filterBarangMasuk);
    filterKategoriBM.addEventListener('change', filterBarangMasuk);
    // filterSumberBM.addEventListener('change', filterBarangMasuk);
    filterSupplierBM.addEventListener('change', filterBarangMasuk);

    function resetFilterBarangMasuk() {
        searchBarangMasuk.value = '';
        filterKategoriBM.value = '';
        // filterSumberBM.value = '';
        filterSupplierBM.value = '';
        filterBarangMasuk();
    }

    // ================= DETAIL TRANSAKSI =================
    let dataCetakBM = {};

    function lihatDetailBM(button) {
        dataCetakBM = {
            kode: button.dataset.kode,
            tanggal: button.dataset.tanggal,
            barang: button.dataset.barang,
            kategori: button.dataset.kategori,
            jumlah: button.dataset.jumlah,
            sumber: button.dataset.sumber,
            supplier: button.dataset.supplier,
            admin: button.dataset.admin,
            catatan: button.dataset.catatan
        };

        document.getElementById('detailKodeBM').innerText = dataCetakBM.kode;
        document.getElementById('detailTanggalBM').innerText = dataCetakBM.tanggal;
        document.getElementById('detailBarangBM').innerText = dataCetakBM.barang;
        document.getElementById('detailKategoriBM').innerText = dataCetakBM.kategori;
        document.getElementById('detailJumlahBM').innerText = dataCetakBM.jumlah;
        document.getElementById('detailSumberBM').innerText = 'Rp ' + parseFloat(dataCetakBM.sumber).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
        document.getElementById('detailSupplierBM').innerText = dataCetakBM.supplier;
        document.getElementById('detailAdminBM').innerText = dataCetakBM.admin;
        document.getElementById('detailCatatanBM').innerText = dataCetakBM.catatan;

        const modal = new bootstrap.Modal(
            document.getElementById('modalDetailBarangMasuk')
        );

        modal.show();
    }

    // ================= CETAK DETAIL =================
    function cetakDetailBM() {
        const d = dataCetakBM;

        const html = `
            <html>
            <head>
                <title>Bukti Barang Masuk ${d.kode}</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 30px; }
                    h2 { text-align: center; }
                    table { width: 100%; border-collapse: collapse; margin-top: 25px; }
                    td { padding: 10px; border-bottom: 1px solid #ddd; }
                    td:first-child { width: 35%; font-weight: bold; }
                    .signature { display: flex; justify-content: space-between; margin-top: 70px; }
                    .sign { width: 40%; text-align: center; }
                </style>
            </head>
            <body>
                <h2>BUKTI BARANG MASUK</h2>
                <p style="text-align:center">No. Referensi: ${d.kode}</p>

                <table>
                    <tr><td>Tanggal</td><td>${d.tanggal}</td></tr>
                    <tr><td>Nama Barang</td><td>${d.barang}</td></tr>
                    <tr><td>Kategori</td><td>${d.kategori}</td></tr>
                    <tr><td>Jumlah Masuk</td><td>${d.jumlah}</td></tr>
                    <tr>
                        <td>Biaya</td>
                        <td>Rp ${Number(d.sumber).toLocaleString('id-ID')}</td>
                    </tr>
                    <tr><td>Supplier</td><td>${d.supplier}</td></tr>
                    <tr><td>Admin</td><td>${d.admin}</td></tr>
                    <tr><td>Catatan</td><td>${d.catatan}</td></tr>
                </table>

                <div class="signature">
                    <div class="sign">
                        Penerima<br><br><br><br>
                        ( __________________ )
                    </div>
                    <div class="sign">
                        Petugas<br><br><br><br>
                        ( ${d.admin} )
                    </div>
                </div>

                <script>
                    window.onload = () => window.print();
                <\/script>
            </body>
            </html>
        `;

        const win = window.open('', '_blank');
        win.document.write(html);
        win.document.close();
    }

    // ================= CETAK RIWAYAT =================
    function cetakBarangMasuk() {
        const rows = tabelBarangMasuk.querySelectorAll('tbody tr');
        let isiTabel = '';

        rows.forEach(row => {
            if (row.style.display === 'none') return;

            const cells = row.querySelectorAll('td');
            isiTabel += '<tr>';

            for (let i = 0; i < cells.length - 1; i++) {
                isiTabel += '<td>' + cells[i].innerText + '</td>';
            }

            isiTabel += '</tr>';
        });

        const win = window.open('', '_blank');

        win.document.write(`
            <html>
            <head>
                <title>Laporan Barang Masuk</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 20px; }
                    h2 { text-align: center; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border: 1px solid #ccc; padding: 8px; font-size: 11px; }
                    th { background: #f1f5f9; }
                </style>
            </head>
            <body>
                <h2>RIWAYAT BARANG MASUK</h2>
                <p>Dicetak: ${new Date().toLocaleString('id-ID')}</p>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Referensi</th>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Sumber</th>
                            <th>Supplier</th>
                            <th>Admin</th>
                        </tr>
                    </thead>
                    <tbody>${isiTabel}</tbody>
                </table>

                <script>
                    window.onload = () => window.print();
                <\/script>
            </body>
            </html>
        `);

        win.document.close();
    }
</script>

<?= $this->endSection(); ?>