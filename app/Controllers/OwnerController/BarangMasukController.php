<?php

namespace App\Controllers\OwnerController;

use App\Controllers\BaseController;
use App\Models\BarangMasukModel;

class BarangMasukController extends BaseController
{
    public function barangmasuk()
    {
        $barangMasukModel = new BarangMasukModel();

        // Ambil data barang masuk dari database
        $barangMasuk = $barangMasukModel->getBarangMasukLengkap();

        // Ambil ID transaksi unik
        $semuaIdTransaksi = array_unique(
            array_column($barangMasuk, 'id_transaksi_masuk')
        );

        // Hitung total barang masuk
        $totalBarang = array_sum(
            array_map('intval', array_column($barangMasuk, 'jumlah'))
        );

        // Filter transaksi hari ini
        $transaksiHariIni = array_unique(
            array_column(
                array_filter($barangMasuk, function ($item) {
                    return date('Y-m-d', strtotime($item['tanggal_masuk']))
                        === date('Y-m-d');
                }),
                'id_transaksi_masuk'
            )
        );

        // Filter transaksi bulan ini
        $transaksiBulanIni = array_unique(
            array_column(
                array_filter($barangMasuk, function ($item) {
                    return date('Y-m', strtotime($item['tanggal_masuk']))
                        === date('Y-m');
                }),
                'id_transaksi_masuk'
            )
        );

        $data = [
            'barangMasuk' => $barangMasuk,

            'statistik' => [
                'total_transaksi' => count($semuaIdTransaksi),
                'total_barang'    => $totalBarang,
                'transaksi_hari'  => count($transaksiHariIni),
                'transaksi_bulan' => count($transaksiBulanIni),
            ],

            'bulanTahun' => date('F Y'),
        ];

        return view('Owner/barang_masuk/index', $data);
    }
}
