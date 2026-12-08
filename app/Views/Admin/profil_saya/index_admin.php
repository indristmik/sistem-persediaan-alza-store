<?php

/**
 * @var array $pengguna
 */
?>

<?= $this->extend('TemplateAdmin'); ?>
<?= $this->section('content'); ?>

<?php
$nama = $pengguna['nama_lengkap'] ?? '-';
$username = $pengguna['username'] ?? '-';
$peran = ucfirst($pengguna['peran'] ?? 'Admin');
?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-md-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Profil Saya</h4>
            <p class="text-muted mb-0">
                Informasi akun dan identitas Admin Alza Store.
            </p>
        </div>

        <span class="badge bg-light-primary text-primary fs-3 px-3 py-2">
            <iconify-icon icon="solar:user-bold-duotone"
                class="me-1"></iconify-icon>
            Profil Admin
        </span>
    </div>

    <!-- NOTIFIKASI -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')); ?>
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')); ?>
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row">

        <!-- PROFIL UTAMA -->
        <div class="col-lg-4">

            <div class="card">
                <div class="card-body text-center">

                    <div class="mb-3">
                        <img
                            src="<?= base_url('assets/images/profile/user-1.jpg'); ?>"
                            alt="Foto Profil"
                            class="rounded-circle"
                            width="120"
                            height="120"
                            style="object-fit: cover;">
                    </div>

                    <h5 class="fw-semibold mb-1">
                        <?= esc($nama); ?>
                    </h5>

                    <p class="text-muted mb-3">
                        <?= esc($peran); ?> Alza Store
                    </p>

                    <span class="badge bg-light-success text-success px-3 py-2">
                        <iconify-icon icon="solar:check-circle-bold"
                            class="me-1"></iconify-icon>
                        Akun Aktif
                    </span>

                    <hr>

                    <div class="d-grid gap-2">

                        <button type="button"
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditProfil">

                            <iconify-icon icon="solar:pen-bold-duotone"
                                class="me-1"></iconify-icon>
                            Edit Profil
                        </button>

                        <button type="button"
                            class="btn btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalPassword">

                            <iconify-icon icon="solar:lock-password-bold-duotone"
                                class="me-1"></iconify-icon>
                            Ubah Password
                        </button>

                    </div>

                </div>
            </div>

        </div>

        <!-- INFORMASI PROFIL -->
        <div class="col-lg-8">

            <div class="card">
                <div class="card-body">

                    <h5 class="card-title fw-semibold mb-4">
                        Informasi Akun
                    </h5>

                    <div class="row">

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                ID Pengguna
                            </small>
                            <h6 class="fw-semibold mb-0">
                                <?= esc($pengguna['id_pengguna']); ?>
                            </h6>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                Nama Lengkap
                            </small>
                            <h6 class="fw-semibold mb-0">
                                <?= esc($nama); ?>
                            </h6>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                Username
                            </small>
                            <h6 class="fw-semibold mb-0">
                                <?= esc($username); ?>
                            </h6>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                Hak Akses
                            </small>
                            <span class="badge bg-light-primary text-primary">
                                <?= esc($peran); ?>
                            </span>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                Tanggal Bergabung
                            </small>
                            <h6 class="fw-semibold mb-0">
                                <?= !empty($pengguna['waktu_dibuat'])
                                    ? date('d-m-Y', strtotime($pengguna['waktu_dibuat']))
                                    : '-'; ?>
                            </h6>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">
                                Status Akun
                            </small>
                            <span class="badge bg-light-success text-success">
                                Aktif
                            </span>
                        </div>

                    </div>

                </div>
            </div>

            <!-- INFORMASI SISTEM -->
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title fw-semibold mb-4">
                        Informasi Sistem
                    </h5>

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <div class="bg-light-primary rounded-3 p-3">
                            <iconify-icon
                                icon="solar:calendar-bold-duotone"
                                class="fs-7 text-primary">
                            </iconify-icon>
                        </div>

                        <div>
                            <small class="text-muted">
                                Tanggal Akses
                            </small>
                            <h6 class="fw-semibold mb-0">
                                <?= date('d-m-Y'); ?>
                            </h6>
                        </div>

                    </div>

                    <div class="d-flex align-items-center gap-3">

                        <div class="bg-light-success rounded-3 p-3">
                            <iconify-icon
                                icon="solar:shield-check-bold-duotone"
                                class="fs-7 text-success">
                            </iconify-icon>
                        </div>

                        <div>
                            <small class="text-muted">
                                Hak Akses Sistem
                            </small>
                            <h6 class="fw-semibold mb-0">
                                Pengelola Alza Store
                            </h6>
                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <div class="py-4 text-center">
        <p class="mb-0 fs-3 text-muted">
            Alza Store &copy; <?= date('Y'); ?> - Profil Saya
        </p>
    </div>

</div>

<!-- MODAL EDIT PROFIL -->
<div class="modal fade" id="modalEditProfil" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="<?= site_url('Admin/ProfilSaya/Update'); ?>"
                method="POST">

                <?= csrf_field(); ?>

                <div class="modal-header">
                    <h5 class="modal-title fw-semibold">
                        Edit Profil
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text"
                            name="nama_lengkap"
                            class="form-control"
                            value="<?= esc($nama); ?>"
                            maxlength="100"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text"
                            name="username"
                            class="form-control"
                            value="<?= esc($username); ?>"
                            maxlength="50"
                            required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- MODAL UBAH PASSWORD -->
<div class="modal fade" id="modalPassword" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="<?= site_url('Admin/ProfilSaya/UbahPassword'); ?>"
                method="POST">

                <?= csrf_field(); ?>

                <div class="modal-header">
                    <h5 class="modal-title fw-semibold">
                        Ubah Password
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password"
                            name="password_lama"
                            class="form-control"
                            placeholder="Masukkan password lama"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password"
                            name="password_baru"
                            class="form-control"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password"
                            name="konfirmasi_password"
                            class="form-control"
                            placeholder="Ulangi password baru"
                            required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan Password
                    </button>
                </div>

            </form>

        </div>
    </div>
    <div class="py-4 text-center">
        <p class="mb-0 fs-3 text-muted">
            Alza Store &copy; <?= date('Y'); ?> - Profil Saya
        </p>
    </div>
</div>

<!-- BUKA KEMBALI MODAL JIKA VALIDASI GAGAL -->
<script>
    document.addEventListener('DOMContentLoaded', function() {

        <?php if (session()->getFlashdata('bukaModalEdit')): ?>
            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('modalEditProfil')
            ).show();
        <?php endif; ?>

        <?php if (session()->getFlashdata('bukaModalPassword')): ?>
            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('modalPassword')
            ).show();
        <?php endif; ?>

    });
</script>

<?= $this->endSection(); ?>