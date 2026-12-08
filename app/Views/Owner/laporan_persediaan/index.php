<?php

/**
 * @var array $ringkasan
 * @var array $kategori
 */
?>

<?= $this->extend('TemplateOwner'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <!-- ================= HEADER ================= -->
    <div class="d-md-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Laporan Persediaan</h4>
            <p class="text-muted mb-0">
                Informasi dan laporan ketersediaan stok barang Alza Store.
            </p>
        </div>

        <div class="mt-3 mt-md-0">
            <span class="badge bg-light-primary text-primary fs-3 px-3 py-2">
                <iconify-icon icon="solar:chart-square-bold-duotone"
                    class="me-1"></iconify-icon>
                Laporan Persediaan
            </span>
        </div>
    </div>

    <!-- ================= STATISTIK ================= -->

    <div class="row">

        <!-- TOTAL PRODUK -->
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Produk</p>
                            <h4 class="fw-semibold mb-0">
                                <?= number_format($ringkasan['total_produk'], 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">Jenis produk terdaftar</small>
                        </div>

                        <div class="bg-light-primary rounded-3 p-3">
                            <iconify-icon icon="solar:box-bold-duotone"
                                class="fs-8 text-primary"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOTAL STOK -->
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Stok</p>
                            <h4 class="fw-semibold mb-0">
                                <?= number_format($ringkasan['total_fisik'], 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">Total seluruh varian barang</small>
                        </div>

                        <div class="bg-light-success rounded-3 p-3">
                            <iconify-icon icon="solar:layers-bold-duotone"
                                class="fs-8 text-success"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STOK TERSEDIA -->
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Stok Tersedia</p>
                            <h4 class="fw-semibold mb-0">
                                <?= number_format($ringkasan['stok_tersedia'], 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">Varian dengan stok normal</small>
                        </div>

                        <div class="bg-light-info rounded-3 p-3">
                            <iconify-icon icon="solar:check-circle-bold-duotone"
                                class="fs-8 text-info"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STOK MENIPIS -->
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Stok Menipis</p>
                            <h4 class="fw-semibold mb-0">
                                <?= number_format($ringkasan['stok_menipis'], 0, ',', '.'); ?>
                            </h4>
                            <small class="text-muted">Varian perlu diperhatikan</small>
                        </div>

                        <div class="bg-light-warning rounded-3 p-3">
                            <iconify-icon icon="solar:danger-triangle-bold-duotone"
                                class="fs-8 text-warning"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- ================= RINGKASAN PERSEDIAAN ================= -->

    <?php
    // Total seluruh varian produk
    $totalVarian = $ringkasan['stok_tersedia']
        + $ringkasan['stok_menipis']
        + $ringkasan['stok_habis'];

    // Menghitung persentase masing-masing status
    $persenNormal = $totalVarian > 0
        ? round(($ringkasan['stok_tersedia'] / $totalVarian) * 100, 1)
        : 0;

    $persenMenipis = $totalVarian > 0
        ? round(($ringkasan['stok_menipis'] / $totalVarian) * 100, 1)
        : 0;

    $persenHabis = $totalVarian > 0
        ? round(($ringkasan['stok_habis'] / $totalVarian) * 100, 1)
        : 0;
    ?>

    <div class="row">

        <!-- RINGKASAN KONDISI PERSEDIAAN -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title fw-semibold mb-4">
                        Ringkasan Kondisi Persediaan
                    </h5>

                    <div class="row align-items-center">

                        <!-- PERSENTASE STOK NORMAL -->
                        <div class="col-md-4 text-center mb-4 mb-md-0">

                            <div class="position-relative d-inline-flex align-items-center justify-content-center
                            rounded-circle bg-light-primary"
                                style="width: 145px; height: 145px;">

                                <div>
                                    <h3 class="fw-bold text-primary mb-0">
                                        <?= number_format($persenNormal, 1, ',', '.'); ?>%
                                    </h3>

                                    <small class="text-muted">
                                        Stok Normal
                                    </small>
                                </div>

                            </div>

                        </div>

                        <div class="col-md-8">

                            <!-- STOK NORMAL -->
                            <div class="mb-4">

                                <div class="d-flex justify-content-between mb-2">

                                    <span class="fw-semibold fs-3">
                                        Stok Normal
                                    </span>

                                    <span class="fw-semibold text-success">
                                        <?= number_format($ringkasan['stok_tersedia'], 0, ',', '.'); ?> Varian
                                    </span>

                                </div>

                                <div class="progress" style="height: 9px;">

                                    <div class="progress-bar bg-success"
                                        role="progressbar"
                                        style="width: <?= $persenNormal; ?>%"
                                        aria-valuenow="<?= $persenNormal; ?>"
                                        aria-valuemin="0"
                                        aria-valuemax="100">
                                    </div>

                                </div>

                            </div>

                            <!-- STOK MENIPIS -->
                            <div class="mb-4">

                                <div class="d-flex justify-content-between mb-2">

                                    <span class="fw-semibold fs-3">
                                        Stok Menipis
                                    </span>

                                    <span class="fw-semibold text-warning">
                                        <?= number_format($ringkasan['stok_menipis'], 0, ',', '.'); ?> Varian
                                    </span>

                                </div>

                                <div class="progress" style="height: 9px;">

                                    <div class="progress-bar bg-warning"
                                        role="progressbar"
                                        style="width: <?= $persenMenipis; ?>%"
                                        aria-valuenow="<?= $persenMenipis; ?>"
                                        aria-valuemin="0"
                                        aria-valuemax="100">
                                    </div>

                                </div>

                            </div>

                            <!-- STOK HABIS -->
                            <div>

                                <div class="d-flex justify-content-between mb-2">

                                    <span class="fw-semibold fs-3">
                                        Stok Habis
                                    </span>

                                    <span class="fw-semibold text-danger">
                                        <?= number_format($ringkasan['stok_habis'], 0, ',', '.'); ?> Varian
                                    </span>

                                </div>

                                <div class="progress" style="height: 9px;">

                                    <div class="progress-bar bg-danger"
                                        role="progressbar"
                                        style="width: <?= $persenHabis; ?>%"
                                        aria-valuenow="<?= $persenHabis; ?>"
                                        aria-valuemin="0"
                                        aria-valuemax="100">
                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- INFORMASI LAPORAN -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title fw-semibold mb-3">
                        Informasi Laporan
                    </h5>

                    <!-- TANGGAL LAPORAN -->
                    <div class="d-flex align-items-center gap-3 mb-4">

                        <div class="bg-light-primary rounded-3 p-3">
                            <iconify-icon icon="solar:calendar-bold-duotone"
                                class="fs-7 text-primary"></iconify-icon>
                        </div>

                        <div>
                            <small class="text-muted">Tanggal Laporan</small>

                            <h6 class="mb-0 fw-semibold">
                                <?= date('d F Y'); ?>
                            </h6>
                        </div>

                    </div>

                    <!-- PERIODE LAPORAN -->
                    <div class="d-flex align-items-center gap-3 mb-4">

                        <div class="bg-light-success rounded-3 p-3">
                            <iconify-icon icon="solar:refresh-bold-duotone"
                                class="fs-7 text-success"></iconify-icon>
                        </div>

                        <div>
                            <small class="text-muted">Periode Laporan</small>

                            <h6 class="mb-0 fw-semibold">
                                <?php
                                $bulan = [
                                    1 => 'Januari',
                                    'Februari',
                                    'Maret',
                                    'April',
                                    'Mei',
                                    'Juni',
                                    'Juli',
                                    'Agustus',
                                    'September',
                                    'Oktober',
                                    'November',
                                    'Desember'
                                ];

                                echo $bulan[(int) date('n')] . ' ' . date('Y');
                                ?>
                            </h6>
                        </div>

                    </div>

                    <!-- PEMBUAT LAPORAN -->
                    <div class="d-flex align-items-center gap-3">

                        <div class="bg-light-warning rounded-3 p-3">
                            <iconify-icon icon="solar:user-bold-duotone"
                                class="fs-7 text-warning"></iconify-icon>
                        </div>

                        <div>
                            <small class="text-muted">Dibuat Oleh</small>

                            <h6 class="mb-0 fw-semibold">
                                Owner
                            </h6>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>


    <!-- ================= FILTER ================= -->

    <!-- ================= FILTER ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title fw-semibold mb-3">
                        Filter Laporan Persediaan
                    </h5>

                    <div class="row g-3">

                        <!-- CARI PRODUK -->
                        <div class="col-md-4">
                            <label class="form-label">Cari Produk</label>

                            <input type="text"
                                class="form-control"
                                id="searchPersediaan"
                                placeholder="Kode produk atau nama barang...">
                        </div>

                        <!-- FILTER KATEGORI -->
                        <div class="col-md-3">
                            <label class="form-label">Kategori</label>

                            <select class="form-select" id="filterKategori">
                                <option value="">Semua Kategori</option>

                                <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= esc($kat['id_kategori']) ?>">
                                        <?= esc($kat['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <!-- FILTER STATUS -->
                        <div class="col-md-3">
                            <label class="form-label">Status Stok</label>

                            <select class="form-select" id="filterStatus">
                                <option value="">Semua Status</option>
                                <option value="Normal">Normal</option>
                                <option value="Menipis">Menipis</option>
                                <option value="Habis">Habis</option>
                            </select>
                        </div>

                        <!-- RESET FILTER -->
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button"
                                class="btn btn-outline-primary w-100"
                                onclick="resetFilterPersediaan()">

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

    <!-- ================= TABEL LAPORAN ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="d-md-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">
                                Data Laporan Persediaan
                            </h5>

                            <p class="text-muted mb-0 fs-3">
                                Daftar kondisi dan jumlah stok seluruh produk
                            </p>
                        </div>

                        <div class="mt-3 mt-md-0">
                            <button type="button"
                                class="btn btn-outline-primary"
                                onclick="cetakLaporanPersediaan()">

                                <iconify-icon icon="solar:printer-bold-duotone"
                                    class="me-1"></iconify-icon>
                                Cetak Laporan
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle text-nowrap mb-0"
                            id="tablePersediaan">

                            <thead>
                                <tr>
                                    <th class="ps-0">No</th>
                                    <th>Kode Produk</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Stok Awal</th>
                                    <th>Barang Masuk</th>
                                    <th>Barang Keluar</th>
                                    <th>Stok Akhir</th>
                                    <th>Minimal Stok</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>



                            <tbody>

                                <?php if (!empty($persediaan)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($persediaan as $item): ?>

                                        <?php
                                        // Status stok
                                        $status = $item['status_stok'] ?? 'Normal';

                                        // Warna badge status
                                        $warnaStatus = [
                                            'Normal'  => 'bg-light-success text-success',
                                            'Menipis' => 'bg-light-warning text-warning',
                                            'Habis'   => 'bg-light-danger text-danger'
                                        ];

                                        $badge = $warnaStatus[$status] ?? 'bg-light-secondary text-secondary';

                                        // Identitas varian
                                        $identitasVarian = [];

                                        if (!empty($item['warna'])) {
                                            $identitasVarian[] = $item['warna'];
                                        }

                                        if (!empty($item['ukuran'])) {
                                            $identitasVarian[] = 'Ukuran ' . $item['ukuran'];
                                        }

                                        $detailVarian = implode(' / ', $identitasVarian);

                                        // Data stok
                                        $stokAwal = $item['stok_awal'] ?? null;
                                        $barangMasuk = (int) ($item['barang_masuk'] ?? 0);
                                        $barangKeluar = (int) ($item['barang_keluar'] ?? 0);
                                        $stokAkhir = (int) ($item['stok_akhir'] ?? 0);
                                        $stokMinimum = (int) ($item['stok_minimum'] ?? 0);
                                        ?>

                                        <tr
                                            data-kategori="<?= esc($item['id_kategori'] ?? '') ?>"
                                            data-status="<?= esc($status) ?>">

                                            <!-- NOMOR -->
                                            <td class="ps-0">
                                                <?= $no++ ?>
                                            </td>

                                            <!-- KODE PRODUK -->
                                            <td class="fw-semibold">
                                                <?= esc($item['kode_sku'] ?? '-') ?>
                                            </td>

                                            <!-- NAMA PRODUK -->
                                            <td>
                                                <h6 class="mb-0 fw-semibold">
                                                    <?= esc($item['nama_produk'] ?? '-') ?>
                                                </h6>

                                                <small class="text-muted">
                                                    <?= esc($detailVarian ?: 'Varian standar') ?>
                                                </small>
                                            </td>

                                            <!-- KATEGORI -->
                                            <td>
                                                <span class="badge bg-light-primary text-primary">
                                                    <?= esc($item['nama_kategori'] ?? '-') ?>
                                                </span>
                                            </td>

                                            <!-- STOK AWAL -->
                                            <td>
                                                <?= $stokAwal !== null
                                                    ? number_format((float) $stokAwal, 0, ',', '.') . ' Unit'
                                                    : '-' ?>
                                            </td>

                                            <!-- BARANG MASUK -->
                                            <td class="text-success fw-semibold">
                                                <?= number_format($barangMasuk, 0, ',', '.') ?> Unit
                                            </td>

                                            <!-- BARANG KELUAR -->
                                            <td class="text-danger fw-semibold">
                                                <?= number_format($barangKeluar, 0, ',', '.') ?> Unit
                                            </td>

                                            <!-- STOK AKHIR -->
                                            <td class="fw-semibold">
                                                <?= number_format($stokAkhir, 0, ',', '.') ?> Unit
                                            </td>

                                            <!-- MINIMAL STOK -->
                                            <td>
                                                <?= number_format($stokMinimum, 0, ',', '.') ?> Unit
                                            </td>

                                            <!-- STATUS -->
                                            <td>
                                                <span class="badge <?= $badge ?>">
                                                    <?= esc($status) ?>
                                                </span>
                                            </td>

                                            <!-- AKSI -->
                                            <td>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-light-primary"
                                                    onclick="lihatDetailPersediaan(this)"

                                                    data-kode="<?= esc($item['kode_sku'] ?? '-') ?>"
                                                    data-nama="<?= esc($item['nama_produk'] ?? '-') ?>"
                                                    data-kategori="<?= esc($item['nama_kategori'] ?? '-') ?>"
                                                    data-awal="<?= esc($stokAwal !== null ? $stokAwal . ' Unit' : '-') ?>"
                                                    data-masuk="<?= esc($barangMasuk . ' Unit') ?>"
                                                    data-keluar="<?= esc($barangKeluar . ' Unit') ?>"
                                                    data-akhir="<?= esc($stokAkhir . ' Unit') ?>"
                                                    data-minimal="<?= esc($stokMinimum . ' Unit') ?>"
                                                    data-status="<?= esc($status) ?>">

                                                    <iconify-icon
                                                        icon="solar:eye-bold-duotone">
                                                    </iconify-icon>

                                                </button>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="11" class="text-center py-4">
                                            Belum ada data persediaan.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>


                        </table>

                        <!-- DATA KOSONG -->
                        <div id="dataKosongPersediaan"
                            class="text-center py-5 d-none">

                            <iconify-icon icon="solar:magnifer-bold-duotone"
                                class="fs-8 text-muted"></iconify-icon>

                            <h6 class="mt-2">
                                Data persediaan tidak ditemukan
                            </h6>

                            <p class="text-muted mb-0">
                                Coba ubah kata kunci atau filter pencarian.
                            </p>

                        </div>

                    </div>

                    <!-- PAGINATION -->

                    <!-- PAGINATION -->
                    <div class="d-md-flex align-items-center justify-content-between mt-4 gap-3">

                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <p class="text-muted mb-0 fs-3" id="infoPersediaan">
                                Menampilkan 0 data
                            </p>

                            <select class="form-select form-select-sm" id="limitPersediaan"
                                style="width: 75px;">
                                <option value="5" selected>5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>

                        <nav class="mt-3 mt-md-0">
                            <ul class="pagination pagination-sm mb-0"
                                id="paginationPersediaan">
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
            Alza Store &copy; <?= date('Y'); ?> - Laporan Persediaan
        </p>
    </div>

</div>

<!-- ================= MODAL DETAIL ================= -->
<div class="modal fade" id="modalDetailPersediaan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-semibold">
                        Detail Persediaan
                    </h5>
                    <small class="text-muted" id="detailKode"></small>
                </div>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Nama Produk</span>
                    <span class="fw-semibold" id="detailNama"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Kategori</span>
                    <span id="detailKategori"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Stok Awal</span>
                    <span class="fw-semibold" id="detailAwal"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Barang Masuk</span>
                    <span class="fw-semibold text-success" id="detailMasuk"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Barang Keluar</span>
                    <span class="fw-semibold text-danger" id="detailKeluar"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Stok Akhir</span>
                    <span class="fw-semibold" id="detailAkhir"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Minimal Stok</span>
                    <span class="fw-semibold" id="detailMinimal"></span>
                </div>

                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">Status</span>
                    <span id="detailStatus"></span>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light"
                    data-bs-dismiss="modal">
                    Tutup
                </button>

                <button type="button" class="btn btn-primary"
                    onclick="cetakDetailPersediaan()">

                    <iconify-icon icon="solar:printer-bold-duotone"
                        class="me-1"></iconify-icon>
                    Cetak
                </button>
            </div>

        </div>
    </div>
</div>

<!-- ================= SCRIPT ================= -->
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // =========================================
        // ELEMENT
        // =========================================

        const searchPersediaan = document.getElementById('searchPersediaan');
        const filterKategori = document.getElementById('filterKategori');
        const filterStatus = document.getElementById('filterStatus');

        const tablePersediaan = document.getElementById('tablePersediaan');
        const tbody = tablePersediaan.querySelector('tbody');

        const dataKosongPersediaan = document.getElementById('dataKosongPersediaan');

        const paginationPersediaan = document.getElementById('paginationPersediaan');
        const infoPersediaan = document.getElementById('infoPersediaan');
        const limitPersediaan = document.getElementById('limitPersediaan');

        // =========================================
        // STATE
        // =========================================

        let halamanSekarang = 1;
        let jumlahPerHalaman = 5;

        let semuaBaris = Array.from(tbody.querySelectorAll('tr'));

        let dataCetakPersediaan = {};

        // =========================================
        // FORMAT HTML AMAN UNTUK CETAK
        // =========================================

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [char];
            });
        }

        // =========================================
        // FILTER DATA
        // =========================================

        function getDataFilter() {

            const keyword = searchPersediaan.value
                .trim()
                .toLowerCase();

            const kategori = filterKategori.value;
            const status = filterStatus.value;

            return semuaBaris.filter(row => {

                const cocokKeyword = row.innerText
                    .toLowerCase()
                    .includes(keyword);

                const cocokKategori = !kategori || row.dataset.kategori === kategori;

                const cocokStatus = !status || row.dataset.status === status;

                return cocokKeyword && cocokKategori && cocokStatus;

            });

        }

        // =========================================
        // RENDER TABEL DAN PAGINATION
        // =========================================

        function renderPersediaan() {

            const dataFilter = getDataFilter();

            const totalData = dataFilter.length;

            const totalHalaman = jumlahPerHalaman === 'all' ?
                1 :
                Math.max(1, Math.ceil(totalData / jumlahPerHalaman));

            if (halamanSekarang > totalHalaman) {
                halamanSekarang = totalHalaman;
            }

            const awal = jumlahPerHalaman === 'all' ?
                0 :
                (halamanSekarang - 1) * jumlahPerHalaman;

            const akhir = jumlahPerHalaman === 'all' ?
                totalData :
                awal + jumlahPerHalaman;

            const dataHalaman = dataFilter.slice(awal, akhir);

            // Sembunyikan seluruh baris
            semuaBaris.forEach(row => {
                row.style.display = 'none';
            });

            // Tampilkan data sesuai halaman
            dataHalaman.forEach((row, index) => {

                row.style.display = '';

                // Nomor urut otomatis
                row.cells[0].innerText = awal + index + 1;

            });

            // Tampilkan pesan data kosong
            dataKosongPersediaan.classList.toggle(
                'd-none',
                totalData > 0
            );

            // Sembunyikan tabel jika data kosong
            tablePersediaan.style.display =
                totalData > 0 ? '' : 'none';

            // Informasi jumlah data
            if (totalData === 0) {

                infoPersediaan.innerText = 'Menampilkan 0 data';

            } else {

                infoPersediaan.innerText =
                    `Menampilkan ${awal + 1} - ${Math.min(akhir, totalData)} dari ${totalData} data`;

            }

            renderPagination(totalHalaman);

        }

        // =========================================
        // RENDER TOMBOL PAGINATION
        // =========================================

        function renderPagination(totalHalaman) {

            paginationPersediaan.innerHTML = '';

            if (totalHalaman <= 1) return;

            // Tombol sebelumnya
            buatTombolHalaman(
                'Sebelumnya',
                halamanSekarang - 1,
                halamanSekarang === 1
            );

            // Nomor halaman
            for (let i = 1; i <= totalHalaman; i++) {

                buatTombolHalaman(
                    i,
                    i,
                    false,
                    i === halamanSekarang
                );

            }

            // Tombol selanjutnya
            buatTombolHalaman(
                'Selanjutnya',
                halamanSekarang + 1,
                halamanSekarang === totalHalaman
            );

        }

        function buatTombolHalaman(label, halaman, disabled, active = false) {

            const li = document.createElement('li');

            li.className = 'page-item';

            if (disabled) li.classList.add('disabled');
            if (active) li.classList.add('active');

            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'page-link';
            button.innerText = label;
            button.disabled = disabled;

            button.addEventListener('click', function() {

                halamanSekarang = halaman;

                renderPersediaan();

            });

            li.appendChild(button);

            paginationPersediaan.appendChild(li);

        }

        // =========================================
        // EVENT FILTER
        // =========================================

        searchPersediaan.addEventListener('input', function() {

            halamanSekarang = 1;
            renderPersediaan();

        });

        filterKategori.addEventListener('change', function() {

            halamanSekarang = 1;
            renderPersediaan();

        });

        filterStatus.addEventListener('change', function() {

            halamanSekarang = 1;
            renderPersediaan();

        });

        limitPersediaan.addEventListener('change', function() {

            jumlahPerHalaman = this.value === 'all' ?
                'all' :
                parseInt(this.value, 10);

            halamanSekarang = 1;

            renderPersediaan();

        });

        // =========================================
        // RESET FILTER
        // =========================================

        window.resetFilterPersediaan = function() {

            searchPersediaan.value = '';
            filterKategori.value = '';
            filterStatus.value = '';

            halamanSekarang = 1;

            renderPersediaan();

        };

        // =========================================
        // DETAIL PERSEDIAAN
        // =========================================

        window.lihatDetailPersediaan = function(button) {

            dataCetakPersediaan = {

                kode: button.dataset.kode,
                nama: button.dataset.nama,
                kategori: button.dataset.kategori,
                awal: button.dataset.awal,
                masuk: button.dataset.masuk,
                keluar: button.dataset.keluar,
                akhir: button.dataset.akhir,
                minimal: button.dataset.minimal,
                status: button.dataset.status

            };

            document.getElementById('detailKode').innerText =
                dataCetakPersediaan.kode;

            document.getElementById('detailNama').innerText =
                dataCetakPersediaan.nama;

            document.getElementById('detailKategori').innerText =
                dataCetakPersediaan.kategori;

            document.getElementById('detailAwal').innerText =
                dataCetakPersediaan.awal;

            document.getElementById('detailMasuk').innerText =
                dataCetakPersediaan.masuk;

            document.getElementById('detailKeluar').innerText =
                dataCetakPersediaan.keluar;

            document.getElementById('detailAkhir').innerText =
                dataCetakPersediaan.akhir;

            document.getElementById('detailMinimal').innerText =
                dataCetakPersediaan.minimal;

            const badgeStatus = {
                Normal: 'bg-light-success text-success',
                Menipis: 'bg-light-warning text-warning',
                Habis: 'bg-light-danger text-danger'
            };

            document.getElementById('detailStatus').innerHTML =
                `<span class="badge ${badgeStatus[dataCetakPersediaan.status] || 'bg-light-secondary text-secondary'}">
                ${escapeHTML(dataCetakPersediaan.status)}
            </span>`;

            const modalElement = document.getElementById('modalDetailPersediaan');

            bootstrap.Modal.getOrCreateInstance(modalElement).show();

        };

        // =========================================
        // CETAK DETAIL PERSEDIAAN
        // =========================================

        window.cetakDetailPersediaan = function() {

            if (!dataCetakPersediaan.kode) {
                alert('Pilih data persediaan terlebih dahulu.');
                return;
            }

            const d = dataCetakPersediaan;

            const html = `
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Detail Persediaan ${escapeHTML(d.kode)}</title>

            <style>
                body {
                    font-family: Arial, sans-serif;
                    padding: 30px;
                    color: #333;
                }

                h2 {
                    text-align: center;
                }

                p {
                    text-align: center;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 25px;
                }

                td {
                    padding: 12px;
                    border-bottom: 1px solid #ddd;
                }

                td:first-child {
                    width: 35%;
                    font-weight: bold;
                }
            </style>
        </head>

        <body>

            <h2>LAPORAN DETAIL PERSEDIAAN</h2>

            <p>Kode Produk: ${escapeHTML(d.kode)}</p>

            <table>
                <tr><td>Nama Produk</td><td>${escapeHTML(d.nama)}</td></tr>
                <tr><td>Kategori</td><td>${escapeHTML(d.kategori)}</td></tr>
                <tr><td>Stok Awal</td><td>${escapeHTML(d.awal)}</td></tr>
                <tr><td>Barang Masuk</td><td>${escapeHTML(d.masuk)}</td></tr>
                <tr><td>Barang Keluar</td><td>${escapeHTML(d.keluar)}</td></tr>
                <tr><td>Stok Akhir</td><td>${escapeHTML(d.akhir)}</td></tr>
                <tr><td>Minimal Stok</td><td>${escapeHTML(d.minimal)}</td></tr>
                <tr><td>Status</td><td>${escapeHTML(d.status)}</td></tr>
            </table>

            <p style="margin-top:30px">
                Dicetak: ${new Date().toLocaleString('id-ID')}
            </p>

            <script>
                window.onload = function () {
                    window.print();
                };
            <\/script>

        </body>
        </html>
        `;

            const win = window.open('', '_blank');

            if (!win) {
                alert('Izinkan pop-up browser untuk mencetak laporan.');
                return;
            }

            win.document.write(html);
            win.document.close();

        };

        // =========================================
        // CETAK SELURUH LAPORAN
        // =========================================

        window.cetakLaporanPersediaan = function() {

            // Mengambil seluruh data hasil filter,
            // bukan hanya data pada halaman aktif.
            const dataFilter = getDataFilter();

            if (dataFilter.length === 0) {

                alert('Tidak ada data persediaan yang dapat dicetak.');

                return;

            }

            let isiTabel = '';

            dataFilter.forEach((row, index) => {

                const cells = row.querySelectorAll('td');

                isiTabel += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHTML(cells[1].innerText)}</td>
                    <td>${escapeHTML(cells[2].innerText)}</td>
                    <td>${escapeHTML(cells[3].innerText)}</td>
                    <td>${escapeHTML(cells[4].innerText)}</td>
                    <td>${escapeHTML(cells[5].innerText)}</td>
                    <td>${escapeHTML(cells[6].innerText)}</td>
                    <td>${escapeHTML(cells[7].innerText)}</td>
                    <td>${escapeHTML(cells[8].innerText)}</td>
                    <td>${escapeHTML(cells[9].innerText)}</td>
                </tr>
            `;

            });

            const html = `
        <!DOCTYPE html>
        <html>
        <head>

            <meta charset="UTF-8">

            <title>Laporan Persediaan Alza Store</title>

            <style>

                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    color: #333;
                }

                h2 {
                    text-align: center;
                }

                p {
                    font-size: 12px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                }

                th, td {
                    border: 1px solid #ccc;
                    padding: 8px;
                    font-size: 10px;
                    text-align: left;
                }

                th {
                    background: #f1f5f9;
                }

                @media print {
                    body {
                        padding: 0;
                    }
                }

            </style>

        </head>

        <body>

            <h2>LAPORAN PERSEDIAAN BARANG</h2>

            <p>Alza Store</p>

            <p>
                Tanggal Cetak:
                ${new Date().toLocaleString('id-ID')}
            </p>

            <p>
                Jumlah Data: ${dataFilter.length} Produk
            </p>

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok Awal</th>
                        <th>Barang Masuk</th>
                        <th>Barang Keluar</th>
                        <th>Stok Akhir</th>
                        <th>Minimal Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    ${isiTabel}
                </tbody>

            </table>

            <script>
                window.onload = function () {
                    window.print();
                };
            <\/script>

        </body>
        </html>
        `;

            const win = window.open('', '_blank');

            if (!win) {

                alert('Izinkan pop-up browser untuk mencetak laporan.');

                return;

            }

            win.document.write(html);
            win.document.close();

        };

        // =========================================
        // JALANKAN PERTAMA KALI
        // =========================================

        renderPersediaan();

    });
</script>

<?= $this->endSection(); ?>