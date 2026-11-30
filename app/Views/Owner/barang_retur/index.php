<?php

/**
 * @var array $barangRetur
 * @var array $statistik
 */

$barangRetur = $barangRetur ?? [];
$statistik = $statistik ?? [];
?>

<?= $this->extend('TemplateOwner'); ?>
<?= $this->section('content'); ?>


<div class="container-fluid">

    <!-- ================= HEADER ================= -->
    <div class="d-md-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Barang Retur</h4>
            <p class="text-muted mb-0">
                Riwayat pengembalian barang dari pelanggan maupun ke supplier Alza Store.
            </p>
        </div>

        <div class="mt-3 mt-md-0">
            <span class="badge bg-light-warning text-warning fs-3 px-3 py-2">
                <iconify-icon icon="solar:box-minimalistic-bold-duotone" class="me-1"></iconify-icon>
                Transaksi Retur
            </span>
        </div>
    </div>

    <!-- ================= STATISTIK ================= -->
    <div class="row">

        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Retur</p>
                            <h4 class="fw-semibold mb-0">
                                <?= number_format($statistik['total_retur'] ?? 0, 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">Seluruh transaksi retur</small>
                        </div>
                        <div class="bg-light-primary rounded-3 p-3">
                            <iconify-icon icon="solar:document-text-bold-duotone"
                                class="fs-8 text-primary"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">

                    <p class="text-muted mb-3">Retur Per Saluran</p>

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

                        <?php if (!empty($statistikSaluran)): ?>

                            <?php foreach ($statistikSaluran as $saluran): ?>

                                <div class="d-flex align-items-center gap-1">

                                    <iconify-icon
                                        icon="solar:shop-bold-duotone"
                                        class="text-primary"
                                        style="font-size: 15px;">
                                    </iconify-icon>

                                    <div>
                                        <h6 class="fw-semibold mb-0" style="font-size: 13px;">
                                            <?= number_format(
                                                (int) $saluran['total_retur'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>
                                        </h6>

                                        <small class="text-muted" style="font-size: 10px;">
                                            <?= esc($saluran['nama_saluran']); ?>
                                        </small>
                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <small class="text-muted">Belum ada data retur.</small>

                        <?php endif; ?>

                    </div>

                </div>
            </div>
        </div>

        <div style="display: none;" class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Retur Supplier</p>
                            <h4 class="fw-semibold mb-0">
                                <?= number_format($statistik['retur_supplier'] ?? 0, 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">Barang dikembalikan ke supplier</small>
                        </div>
                        <div class="bg-light-warning rounded-3 p-3">
                            <iconify-icon icon="solar:undo-right-round-bold-duotone"
                                class="fs-8 text-warning"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Retur Hari Ini</p>

                            <h4 class="fw-semibold mb-0">
                                <?= number_format($retur_hari_ini ?? 0, 0, ',', '.'); ?>
                            </h4>

                            <small class="text-muted">
                                Transaksi retur hari ini
                            </small>
                        </div>

                        <div class="bg-light-warning rounded-3 p-3">
                            <iconify-icon
                                icon="solar:calendar-mark-bold-duotone"
                                class="fs-8 text-warning">
                            </iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Status Selesai</p>
                            <h4 class="fw-semibold mb-0">
                                <?php
                                $totalBarangRetur = array_sum(
                                    array_map(
                                        fn($item) => (int) ($item['jumlah_retur'] ?? 0),
                                        $barangRetur
                                    )
                                );
                                ?>
                                <?= number_format($totalBarangRetur, 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">Barang retur yang telah selesai</small>
                        </div>
                        <div class="bg-light-danger rounded-3 p-3">
                            <iconify-icon icon="solar:clock-circle-bold-duotone"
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
                        Filter Transaksi Retur
                    </h5>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Cari Transaksi</label>
                            <input type="text" class="form-control" id="searchRetur"
                                placeholder="Kode retur, barang, pelanggan, supplier...">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Kategori Retur</label>
                            <select class="form-select" id="filterJenisRetur">
                                <option value="">Semua Kategori</option>

                                <?php
                                $daftarKategori = [];

                                foreach ($barangRetur as $br) {
                                    if (!empty($br['kategori_retur'])) {
                                        $daftarKategori[] = $br['kategori_retur'];
                                    }
                                }

                                $daftarKategori = array_unique($daftarKategori);
                                sort($daftarKategori);
                                ?>

                                <?php foreach ($daftarKategori as $kategori): ?>
                                    <option value="<?= esc($kategori, 'attr'); ?>">
                                        <?= esc($kategori); ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Saluran Penjualan</label>
                            <select class="form-select" id="filterSaluranRetur">
                                <option value="">Semua Saluran</option>

                                <?php
                                $daftarSaluran = [];

                                foreach ($barangRetur as $br) {
                                    if (!empty($br['nama_saluran'])) {
                                        $daftarSaluran[] = $br['nama_saluran'];
                                    }
                                }

                                $daftarSaluran = array_unique($daftarSaluran);
                                sort($daftarSaluran);
                                ?>

                                <?php foreach ($daftarSaluran as $saluran): ?>
                                    <option value="<?= esc($saluran, 'attr'); ?>">
                                        <?= esc($saluran); ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-primary w-100"
                                onclick="resetFilterRetur()">
                                <iconify-icon icon="solar:restart-bold-duotone" class="me-1"></iconify-icon>
                                Reset
                            </button>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ================= TABEL BARANG RETUR ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="d-md-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">
                                Riwayat Barang Retur
                            </h5>
                            <p class="text-muted mb-0 fs-3">
                                Daftar transaksi pengembalian barang
                            </p>
                        </div>

                        <div class="mt-3 mt-md-0">
                            <button type="button" class="btn btn-outline-primary"
                                onclick="cetakBarangRetur()">
                                <iconify-icon icon="solar:printer-bold-duotone" class="me-1"></iconify-icon>
                                Cetak Riwayat
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-nowrap mb-0"
                            id="tableBarangRetur">

                            <thead>
                                <tr>
                                    <th class="ps-0">No</th>
                                    <th>No. Retur</th>
                                    <th>Tanggal</th>
                                    <th>Nama Barang</th>
                                    <th>Informasi Retur</th>
                                    <th>Alasan</th>
                                    <th>Admin</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>


                            <tbody>

                                <?php if (!empty($barangRetur)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($barangRetur as $br): ?>

                                        <tr
                                            data-kategori="<?= esc($br['kategori_retur'] ?? '', 'attr'); ?>"
                                            data-saluran="<?= esc($br['nama_saluran'] ?? '', 'attr'); ?>">

                                            <!-- NOMOR -->
                                            <td class="ps-0">
                                                <?= $no++; ?>
                                            </td>

                                            <!-- NOMOR RETUR -->
                                            <td class="fw-semibold">
                                                <?= esc($br['nomor_retur'] ?? '-'); ?>
                                            </td>

                                            <!-- TANGGAL -->
                                            <td>
                                                <?= !empty($br['tanggal_retur'])
                                                    ? date('d M Y', strtotime($br['tanggal_retur']))
                                                    : '-'; ?>
                                            </td>

                                            <!-- NAMA BARANG -->
                                            <td>
                                                <h6 class="mb-0 fw-semibold">
                                                    <?= esc($br['nama_produk'] ?? '-'); ?>
                                                </h6>

                                                <small class="text-muted">
                                                    <?= esc($br['kode_sku'] ?? '-'); ?>

                                                    <?php if (!empty($br['warna'])): ?>
                                                        | <?= esc($br['warna']); ?>
                                                    <?php endif; ?>

                                                    <?php if (!empty($br['ukuran'])): ?>
                                                        | <?= esc($br['ukuran']); ?>
                                                    <?php endif; ?>
                                                </small>
                                            </td>

                                            <!-- INFORMASI RETUR -->
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">

                                                    <!-- JENIS SALURAN -->
                                                    <?php if (!empty($br['nama_saluran'])): ?>
                                                        <span class="badge bg-light-primary text-primary">
                                                            <iconify-icon icon="solar:shop-bold-duotone"
                                                                class="me-1"></iconify-icon>
                                                            <?= esc($br['nama_saluran']); ?>
                                                        </span>
                                                    <?php endif; ?>

                                                    <!-- NO RESI -->
                                                    <?php if (!empty($br['no_resi'])): ?>
                                                        <span class="badge bg-light-success text-success">
                                                            <iconify-icon icon="solar:delivery-bold-duotone"
                                                                class="me-1"></iconify-icon>
                                                            <?= esc($br['no_resi']); ?>
                                                        </span>
                                                    <?php endif; ?>

                                                    <!-- KATEGORI RETUR -->
                                                    <?php if (!empty($br['kategori_retur'])): ?>
                                                        <span class="badge bg-light-warning text-warning">
                                                            <iconify-icon icon="solar:info-circle-bold-duotone"
                                                                class="me-1"></iconify-icon>
                                                            <?= esc($br['kategori_retur']); ?>
                                                        </span>
                                                    <?php endif; ?>

                                                    <!-- JUMLAH -->
                                                    <?php if (!empty($br['jumlah_retur'])): ?>
                                                        <span class="badge bg-light-danger text-danger">
                                                            <iconify-icon icon="solar:box-bold-duotone"
                                                                class="me-1"></iconify-icon>
                                                            <?= number_format(
                                                                (int) $br['jumlah_retur'],
                                                                0,
                                                                ',',
                                                                '.'
                                                            ); ?> Pcs
                                                        </span>
                                                    <?php endif; ?>

                                                </div>
                                            </td>

                                            <!-- Alasan -->
                                            <td>
                                                <?= esc($br['alasan'] ?? '-'); ?>
                                            </td>

                                            <!-- ADMIN -->
                                            <td>
                                                <?= esc($br['nama_pengguna'] ?? '-'); ?>
                                            </td>

                                            <!-- AKSI -->
                                            <td>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-light-primary"
                                                    onclick="lihatDetailRetur(this)"

                                                    data-kode="<?= esc($br['nomor_retur'] ?? '-', 'attr'); ?>"

                                                    data-tanggal="<?= esc(
                                                                        !empty($br['tanggal_retur'])
                                                                            ? date('d F Y', strtotime($br['tanggal_retur']))
                                                                            : '-',
                                                                        'attr'
                                                                    ); ?>"

                                                    data-barang="<?= esc($br['nama_produk'] ?? '-', 'attr'); ?>"

                                                    data-produk="<?= esc($br['kode_sku'] ?? '-', 'attr'); ?>"

                                                    data-jenis="<?= esc($br['nama_saluran'] ?? '-', 'attr'); ?>"

                                                    data-jumlah="<?= esc($br['jumlah_retur'] ?? 0, 'attr'); ?>"

                                                    data-alasan="<?= esc($br['alasan'] ?? '-', 'attr'); ?>"

                                                    data-pihak="<?= esc($br['nama_saluran'] ?? '-', 'attr'); ?>"

                                                    data-kondisi="<?= esc($br['tindak_lanjut'] ?? '-', 'attr'); ?>"

                                                    data-status="<?= esc($br['tindak_lanjut'] ?? '-', 'attr'); ?>"

                                                    data-admin="<?= esc($br['id_pengguna'] ?? '-', 'attr'); ?>"

                                                    data-catatan="<?= esc(
                                                                        'Nomor pesanan: ' . ($br['nomor_pesanan'] ?? '-') .
                                                                            ' | Nomor resi: ' . ($br['no_resi'] ?? '-'),
                                                                        'attr'
                                                                    ); ?>">

                                                    <iconify-icon icon="solar:eye-bold-duotone"></iconify-icon>
                                                </button>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            Belum ada transaksi barang retur.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                        <!-- DATA KOSONG -->
                        <div id="dataKosongRetur" class="text-center py-5 d-none">
                            <iconify-icon icon="solar:magnifer-bold-duotone"
                                class="fs-8 text-muted"></iconify-icon>
                            <h6 class="mt-2">Data retur tidak ditemukan</h6>
                            <p class="text-muted mb-0">
                                Coba ubah kata kunci atau filter pencarian.
                            </p>
                        </div>

                    </div>

                    <!-- ================= PAGINATION ================= -->
                    <div class="d-md-flex align-items-center justify-content-between mt-4">
                        <p class="text-muted mb-2 mb-md-0 fs-3">
                            Menampilkan data transaksi barang retur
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
            Alza Store &copy; <?= date('Y'); ?> - Barang Retur
        </p>
    </div>

</div>

<!-- ================= MODAL DETAIL ================= -->
<div class="modal fade" id="modalDetailRetur" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-semibold">Detail Barang Retur</h5>
                    <small class="text-muted" id="detailKodeRetur"></small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Tanggal</span>
                    <span class="fw-semibold" id="detailTanggalRetur"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Nama Barang</span>
                    <span class="fw-semibold" id="detailBarangRetur"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Kode Produk</span>
                    <span class="fw-semibold" id="detailProdukRetur"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Jenis Retur</span>
                    <span id="detailJenisRetur"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Jumlah Retur</span>
                    <span class="fw-semibold" id="detailJumlahRetur"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Pihak Terkait</span>
                    <span class="fw-semibold" id="detailPihakRetur"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Kondisi Barang</span>
                    <span id="detailKondisiRetur"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Status</span>
                    <span id="detailStatusRetur"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Admin</span>
                    <span class="fw-semibold" id="detailAdminRetur"></span>
                </div>

                <div class="mt-3">
                    <label class="text-muted mb-1">Alasan Retur</label>
                    <p class="mb-2" id="detailAlasanRetur"></p>

                    <label class="text-muted mb-1">Catatan</label>
                    <p class="mb-0" id="detailCatatanRetur"></p>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Tutup
                </button>

                <button type="button" class="btn btn-primary" onclick="cetakDetailRetur()">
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
    const searchRetur = document.getElementById('searchRetur');
    const filterJenisRetur = document.getElementById('filterJenisRetur');
    const filterSaluranRetur = document.getElementById('filterSaluranRetur');

    const tabelBarangRetur = document.getElementById('tableBarangRetur');
    const dataKosongRetur = document.getElementById('dataKosongRetur');

    function filterBarangRetur() {

        const keyword = searchRetur.value.toLowerCase();
        const jenis = filterJenisRetur.value;
        const saluran = filterSaluranRetur.value;

        const rows = tabelBarangRetur.querySelectorAll('tbody tr');

        let jumlahTampil = 0;

        rows.forEach(row => {

            const cocokKeyword = row.innerText.toLowerCase().includes(keyword);

            const cocokJenis = !jenis ||
                row.innerText.includes(jenis);

            const cocokSaluran = !saluran ||
                row.dataset.saluran === saluran;

            const tampil = cocokKeyword && cocokJenis && cocokSaluran;

            row.style.display = tampil ? '' : 'none';

            if (tampil) {
                jumlahTampil++;
            }

        });

        dataKosongRetur.classList.toggle('d-none', jumlahTampil > 0);
    }

    searchRetur.addEventListener('input', filterBarangRetur);
    filterJenisRetur.addEventListener('change', filterBarangRetur);
    filterSaluranRetur.addEventListener('change', filterBarangRetur);

    function resetFilterRetur() {

        searchRetur.value = '';
        filterJenisRetur.value = '';
        filterSaluranRetur.value = '';

        filterBarangRetur();
    }

    function filterBarangRetur() {

        const keyword = searchRetur.value.toLowerCase().trim();
        const kategori = filterJenisRetur.value.toLowerCase();
        const saluran = filterSaluranRetur.value.toLowerCase();

        const rows = tabelBarangRetur.querySelectorAll('tbody tr');

        let jumlahTampil = 0;

        rows.forEach(row => {

            // Abaikan baris data kosong
            if (row.querySelectorAll('td').length === 1) {
                row.style.display = 'none';
                return;
            }

            const cocokKeyword = row.innerText
                .toLowerCase()
                .includes(keyword);

            const cocokKategori = !kategori ||
                (row.dataset.kategori || '').toLowerCase() === kategori;

            const cocokSaluran = !saluran ||
                (row.dataset.saluran || '').toLowerCase() === saluran;

            const tampil = cocokKeyword &&
                cocokKategori &&
                cocokSaluran;

            row.style.display = tampil ? '' : 'none';

            if (tampil) {
                jumlahTampil++;
            }

        });

        dataKosongRetur.classList.toggle(
            'd-none',
            jumlahTampil > 0
        );
    }

    // ================= DETAIL RETUR =================
    let dataCetakRetur = {};

    function lihatDetailRetur(button) {

        dataCetakRetur = {
            kode: button.dataset.kode,
            tanggal: button.dataset.tanggal,
            barang: button.dataset.barang,
            produk: button.dataset.produk,
            jenis: button.dataset.jenis,
            jumlah: button.dataset.jumlah,
            alasan: button.dataset.alasan,
            pihak: button.dataset.pihak,
            kondisi: button.dataset.kondisi,
            status: button.dataset.status,
            admin: button.dataset.admin,
            catatan: button.dataset.catatan
        };

        document.getElementById('detailKodeRetur').innerText = dataCetakRetur.kode;
        document.getElementById('detailTanggalRetur').innerText = dataCetakRetur.tanggal;
        document.getElementById('detailBarangRetur').innerText = dataCetakRetur.barang;
        document.getElementById('detailProdukRetur').innerText = dataCetakRetur.produk;
        document.getElementById('detailJenisRetur').innerText = dataCetakRetur.jenis;
        document.getElementById('detailJumlahRetur').innerText = dataCetakRetur.jumlah;
        document.getElementById('detailPihakRetur').innerText = dataCetakRetur.pihak;
        document.getElementById('detailKondisiRetur').innerText = dataCetakRetur.kondisi;
        document.getElementById('detailStatusRetur').innerText = dataCetakRetur.status;
        document.getElementById('detailAdminRetur').innerText = dataCetakRetur.admin;
        document.getElementById('detailAlasanRetur').innerText = dataCetakRetur.alasan;
        document.getElementById('detailCatatanRetur').innerText = dataCetakRetur.catatan;

        const modal = new bootstrap.Modal(
            document.getElementById('modalDetailRetur')
        );

        modal.show();
    }

    // ================= CETAK DETAIL RETUR =================
    function cetakDetailRetur() {
        const d = dataCetakRetur;

        const win = window.open('', '_blank');

        win.document.write(`
            <html>
            <head>
                <title>Bukti Retur ${d.kode}</title>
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
                <h2>BUKTI TRANSAKSI BARANG RETUR</h2>
                <p style="text-align:center">No. Retur: ${d.kode}</p>

                <table>
                    <tr><td>Tanggal</td><td>${d.tanggal}</td></tr>
                    <tr><td>Nama Barang</td><td>${d.barang}</td></tr>
                    <tr><td>Kode Produk</td><td>${d.produk}</td></tr>
                    <tr><td>Jenis Retur</td><td>${d.jenis}</td></tr>
                    <tr><td>Jumlah</td><td>${d.jumlah}</td></tr>
                    <tr><td>Pihak Terkait</td><td>${d.pihak}</td></tr>
                    <tr><td>Kondisi Barang</td><td>${d.kondisi}</td></tr>
                    <tr><td>Alasan Retur</td><td>${d.alasan}</td></tr>
                    <tr><td>Status</td><td>${d.status}</td></tr>
                    <tr><td>Admin</td><td>${d.admin}</td></tr>
                    <tr><td>Catatan</td><td>${d.catatan}</td></tr>
                </table>

                <div class="signature">
                    <div class="sign">
                        Pihak Terkait<br><br><br><br>
                        ( __________________ )
                    </div>
                    <div class="sign">
                        
                    </div>
                </div>

                <script>
                    window.onload = () => window.print();
                <\/script>
            </body>
            </html>
        `);

        win.document.close();
    }

    // ================= CETAK RIWAYAT RETUR =================
    function cetakBarangRetur() {
        const rows = tabelBarangRetur.querySelectorAll('tbody tr');
        let isiTabel = '';
        let nomor = 1;

        rows.forEach(row => {
            if (row.style.display === 'none') return;

            const cells = row.querySelectorAll('td');

            isiTabel += '<tr>';

            isiTabel += '<td>' + nomor++ + '</td>';

            for (let i = 1; i < cells.length - 1; i++) {
                isiTabel += '<td>' + cells[i].innerText + '</td>';
            }

            isiTabel += '</tr>';
        });

        const win = window.open('', '_blank');

        win.document.write(`
            <html>
            <head>
                <title>Laporan Barang Retur</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 20px; }
                    h2 { text-align: center; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border: 1px solid #ccc; padding: 8px; font-size: 11px; }
                    th { background: #f1f5f9; }
                </style>
            </head>
            <body>
                <h2>RIWAYAT BARANG RETUR</h2>
                <p>Dicetak: ${new Date().toLocaleString('id-ID')}</p>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Retur</th>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Jenis Retur</th>
                            <th>Jumlah</th>
                            <th>Alasan</th>
                            <th>Status</th>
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