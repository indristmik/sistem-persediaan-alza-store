<?php

namespace App\Controllers\AdminController;

use App\Controllers\BaseController;
use App\Models\PenggunaModel;

class ProfilController extends BaseController
{
    protected $penggunaModel;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaModel();
    }

    // ================= MENAMPILKAN PROFIL =================

    public function index_admin()
    {
        // Ambil ID pengguna dari session
        $id = session()->get('id_pengguna');

        if (!$id) {
            return redirect()->to(site_url('Login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari data pengguna berdasarkan ID login
        $pengguna = $this->penggunaModel->find($id);

        if (!$pengguna) {
            return redirect()->back()
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        $data = [
            'pengguna' => $pengguna
        ];

        return view('Admin/profil_saya/index_admin', $data);
    }


    // ================= UPDATE PROFIL =================

    public function update()
    {
        $id = session()->get('id_pengguna');

        if (!$id) {
            return redirect()->to(site_url('Login'));
        }

        $pengguna = $this->penggunaModel->find($id);

        if (!$pengguna) {
            return redirect()->back()
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'nama_lengkap' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => 'Nama lengkap wajib diisi.',
                    'max_length' => 'Nama maksimal 100 karakter.'
                ]
            ],

            'username' => [
                'rules' => 'required|max_length[50]|is_unique[pengguna.username,id_pengguna,' . $id . ']',
                'errors' => [
                    'required' => 'Username wajib diisi.',
                    'max_length' => 'Username maksimal 50 karakter.',
                    'is_unique' => 'Username sudah digunakan.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(site_url('Admin/ProfilSaya'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('bukaModalEdit', true);
        }

        $data = [
            'nama_lengkap' => trim($this->request->getPost('nama_lengkap')),
            'username' => trim($this->request->getPost('username'))
        ];

        $this->penggunaModel->update($id, $data);

        return redirect()->to(site_url('Admin/ProfilSaya'))
            ->with('success', 'Profil berhasil diperbarui.');
    }


    // ================= UBAH PASSWORD =================

    public function ubahPassword()
    {
        $id = session()->get('id_pengguna');

        if (!$id) {
            return redirect()->to(site_url('Login'));
        }

        $pengguna = $this->penggunaModel->find($id);

        if (!$pengguna) {
            return redirect()->back()
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi = $this->request->getPost('konfirmasi_password');

        // Periksa password lama
        if (!password_verify($passwordLama, $pengguna['password'])) {
            return redirect()->to(site_url('Admin/ProfilSaya'))
                ->with('error', 'Password lama yang dimasukkan salah.')
                ->with('bukaModalPassword', true);
        }

        // Validasi password baru
        $rules = [
            'password_baru' => [
                'rules' => 'required|min_length[8]|max_length[255]',
                'errors' => [
                    'required' => 'Password baru wajib diisi.',
                    'min_length' => 'Password minimal 8 karakter.',
                    'max_length' => 'Password terlalu panjang.'
                ]
            ],

            'konfirmasi_password' => [
                'rules' => 'required|matches[password_baru]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi.',
                    'matches' => 'Konfirmasi password tidak cocok.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(site_url('Admin/ProfilSaya'))
                ->with('errors', $this->validator->getErrors())
                ->with('bukaModalPassword', true);
        }

        // Simpan password baru dalam bentuk hash
        $this->penggunaModel->update($id, [
            'password' => password_hash(
                $passwordBaru,
                PASSWORD_DEFAULT
            )
        ]);

        return redirect()->to(site_url('Admin/ProfilSaya'))
            ->with('success', 'Password berhasil diperbarui.');
    }
}
