<?php

namespace App\Controllers\OwnerController;

use App\Controllers\BaseController;
use App\Models\PenggunaModel;

class ManajemenUserController extends BaseController
{
    protected $penggunaModel;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaModel();
    }

    // ================= READ DATA PENGGUNA =================
    public function manajemenuser()
    {
        $pengguna = $this->penggunaModel
            ->select('id_pengguna, username, nama_lengkap, peran, waktu_dibuat')
            ->orderBy('id_pengguna', 'DESC')
            ->findAll();

        $totalUser = count($pengguna);

        $totalOwner = count(array_filter($pengguna, function ($user) {
            return strtolower($user['peran']) === 'owner';
        }));

        $totalAdmin = count(array_filter($pengguna, function ($user) {
            return strtolower($user['peran']) === 'admin';
        }));

        $penggunaTerbaru = !empty($pengguna)
            ? $pengguna[0]
            : null;

        $data = [
            'pengguna'        => $pengguna,
            'totalUser'       => $totalUser,
            'totalOwner'      => $totalOwner,
            'totalAdmin'      => $totalAdmin,
            'penggunaTerbaru' => $penggunaTerbaru
        ];

        return view('Owner/manajemen_user/index', $data);
    }


    // ================= CREATE DATA PENGGUNA =================
    public function tambah()
    {
        $rules = [
            'nama_lengkap' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => 'Nama lengkap wajib diisi.',
                    'max_length' => 'Nama lengkap maksimal 100 karakter.'
                ]
            ],

            'username' => [
                'rules' => 'required|max_length[50]|is_unique[pengguna.username]',
                'errors' => [
                    'required' => 'Username wajib diisi.',
                    'max_length' => 'Username maksimal 50 karakter.',
                    'is_unique' => 'Username sudah digunakan.'
                ]
            ],

            'password' => [
                'rules' => 'required|min_length[8]|max_length[255]',
                'errors' => [
                    'required' => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 8 karakter.',
                    'max_length' => 'Password terlalu panjang.'
                ]
            ],  

            'password_confirm' => [
                'rules' => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi.',
                    'matches' => 'Konfirmasi password tidak cocok.'
                ]
            ],

            'peran' => [
                'rules' => 'required|in_list[owner,admin]',
                'errors' => [
                    'required' => 'Role wajib dipilih.',
                    'in_list' => 'Role tidak valid.'
                ]
            ]
        ];

        // Validasi input
        if (!$this->validate($rules)) {
            return redirect()->to(site_url('Owner/ManajemenUser'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('bukaModalTambah', true);
        }

        // Data yang akan disimpan
        $data = [
            'nama_lengkap' => trim($this->request->getPost('nama_lengkap')),
            'username'     => trim($this->request->getPost('username')),
            'password'     => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'peran'        => $this->request->getPost('peran'),
            'waktu_dibuat' => date('Y-m-d H:i:s')
        ];

        // Simpan ke database
        $this->penggunaModel->insert($data);

        return redirect()->to(site_url('Owner/ManajemenUser'))
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }


    // ================= UPDATE DATA PENGGUNA =================

    public function update($id)
    {
        // Cari pengguna berdasarkan ID
        $user = $this->penggunaModel->find($id);

        if (!$user) {
            return redirect()->to(site_url('Owner/ManajemenUser'))
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        // Ambil input password
        $password = $this->request->getPost('password');

        // Aturan validasi
        $rules = [
            'nama_lengkap' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => 'Nama lengkap wajib diisi.',
                    'max_length' => 'Nama lengkap maksimal 100 karakter.'
                ]
            ],

            'username' => [
                'rules' => 'required|max_length[50]|is_unique[pengguna.username,id_pengguna,' . $id . ']',
                'errors' => [
                    'required' => 'Username wajib diisi.',
                    'max_length' => 'Username maksimal 50 karakter.',
                    'is_unique' => 'Username sudah digunakan.'
                ]
            ],

            'peran' => [
                'rules' => 'required|in_list[owner,admin]',
                'errors' => [
                    'required' => 'Role wajib dipilih.',
                    'in_list' => 'Role tidak valid.'
                ]
            ],

            'password' => [
                'rules' => 'permit_empty|min_length[8]|max_length[255]',
                'errors' => [
                    'min_length' => 'Password minimal 8 karakter.',
                    'max_length' => 'Password terlalu panjang.'
                ]
            ]
        ];

        // Validasi input
        if (!$this->validate($rules)) {
            return redirect()->to(site_url('Owner/ManajemenUser'))
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        // Data yang akan diperbarui
        $data = [
            'nama_lengkap' => trim($this->request->getPost('nama_lengkap')),
            'username'     => trim($this->request->getPost('username')),
            'peran'        => $this->request->getPost('peran')
        ];

        // Password hanya diperbarui jika diisi
        if (!empty($password)) {
            $data['password'] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }

        // Update database
        $this->penggunaModel->update($id, $data);

        return redirect()->to(site_url('Owner/ManajemenUser'))
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // ================= DELETE DATA PENGGUNA =================

    // ================= DELETE DATA PENGGUNA =================

    public function hapus($id)
    {
        $user = $this->penggunaModel->find($id);

        if (!$user) {
            return redirect()->to(site_url('Owner/ManajemenUser'))
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        // Jangan menghapus akun yang sedang digunakan
        if ($id == session()->get('id_pengguna')) {
            return redirect()->to(site_url('Owner/ManajemenUser'))
                ->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        $this->penggunaModel->delete($id);

        return redirect()->to(site_url('Owner/ManajemenUser'))
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
