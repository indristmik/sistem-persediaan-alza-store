<?php

/**
 * @var array $pengguna
 * @var int $totalUser
 * @var int $totalOwner
 * @var int $totalAdmin
 * @var array|null $penggunaTerbaru
 */
?>
<?= $this->extend('TemplateOwner'); ?>
<?= $this->section('content'); ?>
<?php if (session()->getFlashdata('success')) : ?>

    <div class="alert alert-light-success d-flex align-items-center mb-3">

        <iconify-icon
            icon="solar:check-circle-bold-duotone"
            class="fs-6 text-success me-2">
        </iconify-icon>

        <?= esc(session()->getFlashdata('success')); ?>

    </div>

<?php endif; ?>
<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-light-danger d-flex align-items-center mb-3">
        <iconify-icon
            icon="solar:danger-circle-bold-duotone"
            class="fs-6 text-danger me-2">
        </iconify-icon>

        <?= esc(session()->getFlashdata('error')); ?>
    </div>
<?php endif; ?>
<div class="container-fluid">

    <!-- ================= HEADER ================= -->
    <div class="d-md-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Manajemen User</h4>
            <p class="text-muted mb-0">
                Kelola akun Owner dan Admin Alza Store.
            </p>
        </div>

        <div class="mt-3 mt-md-0">
            <span class="badge bg-light-primary text-primary fs-3 px-3 py-2">
                <iconify-icon icon="solar:users-group-rounded-bold-duotone"
                    class="me-1"></iconify-icon>
                Data Pengguna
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
                            <p class="text-muted mb-1">Total User</p>
                            <!-- <h4 class="fw-semibold mb-0" id="totalUser">8</h4> -->
                            <h4 class="fw-semibold mb-0" id="totalUser">
                                <?= $totalUser; ?>
                            </h4>
                            <small class="text-muted">Seluruh akun</small>
                        </div>
                        <div class="bg-light-primary rounded-3 p-3">
                            <iconify-icon icon="solar:users-group-rounded-bold-duotone"
                                class="fs-8 text-primary"></iconify-icon>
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
                            <p class="text-muted mb-1">User Owner</p>
                            <!-- <h4 class="fw-semibold mb-0" id="totalOwner">1</h4> -->
                            <h4 class="fw-semibold mb-0" id="totalOwner">
                                <?= $totalOwner; ?>
                            </h4>
                            <small class="text-muted">Pemilik sistem</small>
                        </div>
                        <div class="bg-light-warning rounded-3 p-3">
                            <iconify-icon icon="solar:shield-user-bold-duotone"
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
                            <p class="text-muted mb-1">User Admin</p>
                            <!-- <h4 class="fw-semibold mb-0" id="totalAdmin">7</h4> -->
                            <h4 class="fw-semibold mb-0" id="totalAdmin">
                                <?= $totalAdmin; ?>
                            </h4>
                            <small class="text-muted">Pengelola transaksi</small>
                        </div>
                        <div class="bg-light-success rounded-3 p-3">
                            <iconify-icon icon="solar:user-bold-duotone"
                                class="fs-8 text-success"></iconify-icon>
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
                            <p class="text-muted mb-1">User Aktif</p>
                            <!-- <h4 class="fw-semibold mb-0" id="totalAktif">7</h4> -->
                            <p class="text-muted mb-1">Pengguna Terbaru</p>

                            <h6 class="fw-semibold mb-0" id="totalAktif">
                                <?= $penggunaTerbaru
                                    ? esc($penggunaTerbaru['nama_lengkap'])
                                    : '-'; ?>
                            </h6>

                            <small class="text-muted">Akun terakhir terdaftar</small>
                            <small class="text-muted">Akun aktif</small>
                        </div>
                        <div class="bg-light-info rounded-3 p-3">
                            <iconify-icon icon="solar:user-check-bold-duotone"
                                class="fs-8 text-info"></iconify-icon>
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
                        Filter Pengguna
                    </h5>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Cari User</label>
                            <input type="text" class="form-control"
                                id="searchUser"
                                placeholder="Nama lengkap atau username...">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Role</label>
                            <select class="form-select" id="filterRole">
                                <option value="">Semua Role</option>
                                <option value="owner">Owner</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button"
                                class="btn btn-outline-primary w-100"
                                onclick="resetFilterUser()">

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

    <!-- ================= TABEL USER ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="d-md-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">
                                Daftar Pengguna
                            </h5>
                            <p class="text-muted mb-0 fs-3">
                                Informasi akun yang terdaftar pada sistem
                            </p>
                        </div>

                        <div class="mt-3 mt-md-0">
                            <button type="button" class="btn btn-primary"
                                onclick="bukaTambahUser()">

                                <iconify-icon icon="solar:user-plus-bold-duotone"
                                    class="me-1"></iconify-icon>

                                Tambah User
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-nowrap mb-0"
                            id="tableUser">

                            <thead>
                                <tr>
                                    <th class="ps-0">No</th>
                                    <th>Pengguna</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Terdaftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>


                            <tbody>

                                <?php if (!empty($pengguna)) : ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($pengguna as $user) : ?>

                                        <?php
                                        $role = strtolower($user['peran']);

                                        $warna = $role === 'owner'
                                            ? 'primary'
                                            : 'success';

                                        $ikon = $role === 'owner'
                                            ? 'solar:shield-user-bold-duotone'
                                            : 'solar:user-bold-duotone';

                                        $tanggal = !empty($user['waktu_dibuat'])
                                            ? date('d M Y', strtotime($user['waktu_dibuat']))
                                            : '-';
                                        ?>

                                        <tr data-role="<?= esc($role); ?>">

                                            <td class="ps-0">
                                                <?= $no++; ?>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">

                                                    <div class="rounded-circle bg-light-<?= $warna; ?> text-<?= $warna; ?> d-flex align-items-center justify-content-center me-3"
                                                        style="width:40px;height:40px;">

                                                        <iconify-icon
                                                            icon="<?= $ikon; ?>"
                                                            class="fs-6">
                                                        </iconify-icon>

                                                    </div>

                                                    <div>
                                                        <h6 class="mb-0 fw-semibold">
                                                            <?= esc($user['nama_lengkap']); ?>
                                                        </h6>

                                                        <small class="text-muted">
                                                            <?= ucfirst(esc($role)); ?>
                                                        </small>
                                                    </div>

                                                </div>
                                            </td>

                                            <td>
                                                <?= esc($user['username']); ?>
                                            </td>

                                            <td>
                                                <span class="badge bg-light-<?= $warna; ?> text-<?= $warna; ?>">
                                                    <?= ucfirst(esc($role)); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= esc($tanggal); ?>
                                            </td>


                                            <td>
                                                <div class="d-flex gap-1">

                                                    <!-- DETAIL -->
                                                    <button type="button"
                                                        class="btn btn-sm btn-light-primary"
                                                        title="Detail"
                                                        onclick="detailUser(this)"
                                                        data-id="<?= esc($user['id_pengguna']); ?>"
                                                        data-nama="<?= esc($user['nama_lengkap']); ?>"
                                                        data-username="<?= esc($user['username']); ?>"
                                                        data-role="<?= esc($role); ?>"
                                                        data-tanggal="<?= esc($tanggal); ?>">

                                                        <iconify-icon icon="solar:eye-bold-duotone"></iconify-icon>
                                                    </button>

                                                    <!-- EDIT -->
                                                    <button type="button"
                                                        class="btn btn-sm btn-light-warning"
                                                        title="Edit"
                                                        onclick="editUser(this)"
                                                        data-id="<?= esc($user['id_pengguna']); ?>"
                                                        data-nama="<?= esc($user['nama_lengkap']); ?>"
                                                        data-username="<?= esc($user['username']); ?>"
                                                        data-role="<?= esc($role); ?>">

                                                        <iconify-icon icon="solar:pen-bold-duotone"></iconify-icon>
                                                    </button>

                                                    <!-- HAPUS -->
                                                    <button type="button"
                                                        class="btn btn-sm btn-light-danger"
                                                        title="Hapus"
                                                        onclick="hapusUser(
                                                            '<?= esc($user['id_pengguna']); ?>',
                                                            '<?= esc($user['nama_lengkap'], 'js'); ?>'
                                                        )">

                                                        <iconify-icon
                                                            icon="solar:trash-bin-trash-bold-duotone">
                                                        </iconify-icon>

                                                    </button>

                                                </div>
                                            </td>


                                        </tr>

                                    <?php endforeach; ?>

                                <?php else : ?>

                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <span class="text-muted">
                                                Belum ada data pengguna.
                                            </span>
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                        <!-- DATA KOSONG -->
                        <div id="dataKosongUser" class="text-center py-5 d-none">
                            <iconify-icon icon="solar:magnifer-bold-duotone"
                                class="fs-8 text-muted"></iconify-icon>
                            <h6 class="mt-2">Data pengguna tidak ditemukan</h6>
                            <p class="text-muted mb-0">
                                Coba ubah kata kunci atau filter pencarian.
                            </p>
                        </div>

                    </div>

                    <!-- ================= PAGINATION ================= -->
                    <div class="d-md-flex align-items-center justify-content-between mt-4">
                        <p class="text-muted mb-2 mb-md-0 fs-3">
                            Menampilkan data pengguna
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
            Alza Store &copy; <?= date('Y'); ?> - Manajemen User
        </p>
    </div>

</div>


<!-- ================= MODAL TAMBAH USER ================= -->
<div class="modal fade" id="modalUser" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form action="<?= site_url('Owner/ManajemenUser/tambah'); ?>"
                method="POST">

                <?= csrf_field(); ?>

                <!-- HEADER -->
                <div class="modal-header">

                    <div>
                        <h5 class="modal-title fw-semibold">
                            Tambah User
                        </h5>

                        <small class="text-muted">
                            Form akun pengguna Alza Store
                        </small>
                    </div>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <!-- BODY -->
                <div class="modal-body">

                    <?php $errors = session()->getFlashdata('errors') ?? []; ?>

                    <?php if (!empty($errors)) : ?>

                        <div class="alert alert-danger">
                            <strong>Periksa kembali data:</strong>

                            <ul class="mb-0 mt-2">
                                <?php foreach ($errors as $error) : ?>
                                    <li><?= esc($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                    <?php endif; ?>

                    <!-- NAMA LENGKAP -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                            class="form-control"
                            name="nama_lengkap"
                            value="<?= old('nama_lengkap'); ?>"
                            placeholder="Masukkan nama lengkap"
                            maxlength="100"
                            required>

                    </div>

                    <!-- USERNAME -->
                    <div class="mb-3">

                        <label class="form-label">
                            Username
                        </label>

                        <input type="text"
                            class="form-control"
                            name="username"
                            value="<?= old('username'); ?>"
                            placeholder="Masukkan username"
                            maxlength="50"
                            required>

                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input type="password"
                            class="form-control"
                            name="password"
                            placeholder="Masukkan password"
                            minlength="8"
                            required>

                        <small class="text-muted">
                            Password minimal 8 karakter.
                        </small>

                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <div class="mb-3">

                        <label class="form-label">
                            Konfirmasi Password
                        </label>

                        <input type="password"
                            class="form-control"
                            name="password_confirm"
                            placeholder="Masukkan ulang password"
                            minlength="8"
                            required>

                    </div>

                    <!-- ROLE -->
                    <div class="mb-3">

                        <label class="form-label">
                            Role Pengguna
                        </label>

                        <select class="form-select"
                            name="peran"
                            required>

                            <option value="">
                                Pilih Role
                            </option>

                            <option value="admin"
                                <?= old('peran') === 'admin' ? 'selected' : ''; ?>>
                                Admin
                            </option>

                            <option value="owner"
                                <?= old('peran') === 'owner' ? 'selected' : ''; ?>>
                                Owner
                            </option>

                        </select>

                    </div>

                    <!-- INFORMASI -->
                    <div class="alert alert-light-primary mb-0">

                        <iconify-icon
                            icon="solar:info-circle-bold-duotone"
                            class="me-1">
                        </iconify-icon>

                        Password akan dienkripsi sebelum disimpan
                        ke database.

                    </div>

                </div>

                <!-- FOOTER -->
                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button type="submit"
                        class="btn btn-primary">

                        <iconify-icon
                            icon="solar:diskette-bold-duotone"
                            class="me-1">
                        </iconify-icon>

                        Simpan User

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ================= MODAL DETAIL ================= -->

<div class="modal fade" id="modalDetailUser" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-semibold">
                        Detail Pengguna
                    </h5>

                    <small class="text-muted" id="detailUsernameUser"></small>
                </div>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">ID Pengguna</span>
                    <span class="fw-semibold" id="detailIdUser"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Nama Lengkap</span>
                    <span class="fw-semibold" id="detailNamaUser"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Username</span>
                    <span class="fw-semibold" id="detailUsernameValue"></span>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Role</span>
                    <span id="detailRoleUser"></span>
                </div>

                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">Tanggal Terdaftar</span>
                    <span class="fw-semibold" id="detailTanggalUser"></span>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light"
                    data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>


<!-- ================= MODAL EDIT USER ================= -->

<div class="modal fade" id="modalEditUser" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form id="formEditUser" method="POST">

                <?= csrf_field(); ?>

                <div class="modal-header">

                    <div>
                        <h5 class="modal-title fw-semibold">
                            Edit User
                        </h5>

                        <small class="text-muted">
                            Perbarui informasi akun pengguna Alza Store
                        </small>
                    </div>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <input type="hidden"
                        name="id_pengguna"
                        id="editIdUser">

                    <!-- NAMA -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                            class="form-control"
                            name="nama_lengkap"
                            id="editNamaUser"
                            maxlength="100"
                            required>

                    </div>

                    <!-- USERNAME -->
                    <div class="mb-3">

                        <label class="form-label">
                            Username
                        </label>

                        <input type="text"
                            class="form-control"
                            name="username"
                            id="editUsernameUser"
                            maxlength="50"
                            required>

                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">

                        <label class="form-label">
                            Password Baru
                        </label>

                        <input type="password"
                            class="form-control"
                            name="password"
                            placeholder="Kosongkan jika tidak ingin mengganti password"
                            minlength="8">

                        <small class="text-muted">
                            Password minimal 8 karakter jika ingin diganti.
                        </small>

                    </div>

                    <!-- ROLE -->
                    <div class="mb-3">

                        <label class="form-label">
                            Role Pengguna
                        </label>

                        <select class="form-select"
                            name="peran"
                            id="editRoleUser"
                            required>

                            <option value="admin">Admin</option>
                            <option value="owner">Owner</option>

                        </select>

                    </div>

                    <div class="alert alert-light-primary mb-0">

                        <iconify-icon
                            icon="solar:info-circle-bold-duotone"
                            class="me-1">
                        </iconify-icon>

                        Kosongkan password apabila tidak ingin mengubah password lama.

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                        class="btn btn-primary">

                        <iconify-icon
                            icon="solar:diskette-bold-duotone"
                            class="me-1">
                        </iconify-icon>

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ================= MODAL KONFIRMASI HAPUS USER ================= -->

<div class="modal fade" id="modalHapusUser" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="formHapusUser" method="POST">

                <?= csrf_field(); ?>

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold">
                        Konfirmasi Hapus Akun
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body text-center py-4">

                    <div class="mb-3">
                        <div class="bg-light-danger rounded-circle d-inline-flex
                            align-items-center justify-content-center"
                            style="width:70px;height:70px;">

                            <iconify-icon
                                icon="solar:trash-bin-trash-bold-duotone"
                                class="fs-8 text-danger">
                            </iconify-icon>

                        </div>
                    </div>

                    <h5 class="fw-semibold mb-2">
                        Apakah kamu yakin?
                    </h5>

                    <p class="text-muted mb-2">
                        Kamu akan menghapus akun pengguna:
                    </p>

                    <h6 class="fw-bold text-dark" id="namaUserHapus">
                        -
                    </h6>

                    <div class="alert alert-light-danger mt-3 mb-0">
                        <small>
                            <iconify-icon
                                icon="solar:info-circle-bold"
                                class="me-1">
                            </iconify-icon>

                            Akun yang sudah dihapus tidak dapat dipulihkan.
                        </small>
                    </div>

                </div>

                <div class="modal-footer justify-content-center border-0 pt-0">

                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                        class="btn btn-danger">

                        <iconify-icon
                            icon="solar:trash-bin-trash-bold-duotone"
                            class="me-1">
                        </iconify-icon>

                        Ya, Hapus Akun

                    </button>

                </div>

            </form>

        </div>
    </div>
</div>


<script>
    // ================= SEARCH & FILTER =================

    const searchUser = document.getElementById('searchUser');
    const filterRole = document.getElementById('filterRole');
    const tableUser = document.getElementById('tableUser');
    const dataKosongUser = document.getElementById('dataKosongUser');

    function filterUser() {

        const keyword = searchUser.value.toLowerCase();
        const role = filterRole.value.toLowerCase();

        const rows = tableUser.querySelectorAll('tbody tr');

        let jumlahTampil = 0;

        rows.forEach(row => {

            const cocokKeyword =
                row.innerText.toLowerCase().includes(keyword);

            const cocokRole = !role || row.dataset.role === role;

            const tampil = cocokKeyword && cocokRole;

            row.style.display = tampil ? '' : 'none';

            if (tampil) {
                jumlahTampil++;
            }

        });

        dataKosongUser.classList.toggle(
            'd-none',
            jumlahTampil > 0
        );
    }

    searchUser.addEventListener('input', filterUser);

    filterRole.addEventListener('change', filterUser);


    // ================= RESET FILTER =================

    function resetFilterUser() {

        searchUser.value = '';
        filterRole.value = '';

        filterUser();
    }


    // ================= DETAIL USER =================

    function detailUser(button) {

        document.getElementById('detailIdUser').innerText =
            button.dataset.id;

        document.getElementById('detailNamaUser').innerText =
            button.dataset.nama;

        document.getElementById('detailUsernameUser').innerText =
            button.dataset.username;

        document.getElementById('detailUsernameValue').innerText =
            button.dataset.username;

        document.getElementById('detailRoleUser').innerText =
            button.dataset.role.charAt(0).toUpperCase() +
            button.dataset.role.slice(1);

        document.getElementById('detailTanggalUser').innerText =
            button.dataset.tanggal;

        const modal = new bootstrap.Modal(
            document.getElementById('modalDetailUser')
        );

        modal.show();
    }

    // ================= MODAL TAMBAH USER =================

    const modalUserElement = document.getElementById('modalUser');

    function bukaTambahUser() {

        const modal = bootstrap.Modal.getOrCreateInstance(
            modalUserElement
        );

        modal.show();
    }


    // ================= BUKA MODAL JIKA VALIDASI GAGAL =================

    <?php if (session()->getFlashdata('bukaModalTambah')) : ?>

        document.addEventListener('DOMContentLoaded', function() {

            const modal = bootstrap.Modal.getOrCreateInstance(
                modalUserElement
            );

            modal.show();

        });

    <?php endif; ?>


    // ================= EDIT USER =================

    function editUser(button) {

        document.getElementById('editIdUser').value =
            button.dataset.id;

        document.getElementById('editNamaUser').value =
            button.dataset.nama;

        document.getElementById('editUsernameUser').value =
            button.dataset.username;

        document.getElementById('editRoleUser').value =
            button.dataset.role;

        // Atur action form berdasarkan ID pengguna
        document.getElementById('formEditUser').action =
            "<?= site_url('Owner/ManajemenUser/update/'); ?>" +
            button.dataset.id;

        const modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEditUser')
        );

        modal.show();
    }



    // ================= KONFIRMASI HAPUS USER =================

    function hapusUser(id, nama) {

        // Tampilkan nama pengguna
        document.getElementById('namaUserHapus').innerText = nama;

        // Atur URL tujuan berdasarkan ID pengguna
        document.getElementById('formHapusUser').action =
            "<?= site_url('Owner/ManajemenUser/hapus/'); ?>" + id;

        // Tampilkan modal konfirmasi
        const modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalHapusUser')
        );

        modal.show();
    }
</script>

<?= $this->endSection(); ?>