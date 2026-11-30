<?php

namespace App\Controllers\OwnerController;

use App\Controllers\BaseController;
use App\Models\BarangKeluarModel;
use App\Models\KategoriModel;

class BarangKeluarController extends BaseController
{
    public function barangkeluar()
    {
        $barangKeluarModel = new BarangKeluarModel();
        $kategoriModel     = new KategoriModel();

        // Data transaksi barang keluar
        $barangKeluar = $barangKeluarModel->getBarangKeluarLengkap();

        // Data kategori
        $kategori = $kategoriModel->findAll();

        // Statistik barang keluar
        $statistik = $barangKeluarModel->getStatistikBarangKeluar();

        // Bulan dan tahun
        $bulanTahun = date('F Y');

        return view('Owner/barang_keluar/index', [
            'barangKeluar' => $barangKeluar,
            'kategori'     => $kategori,
            'statistik'    => $statistik,
            'bulanTahun'   => $bulanTahun
        ]);
    }
}
