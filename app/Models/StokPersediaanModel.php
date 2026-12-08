<?php

namespace App\Models;

use CodeIgniter\Model;

class StokPersediaanModel extends Model
{
    protected $table      = 'varian_produk';
    protected $primaryKey = 'id_varian';

    /**
     * Mengambil data stok persediaan lengkap dengan filter kategori, ukuran, dan status
     */
    // public function getStokPersediaan($filterKategori = null, $filterUkuran = null, $filterStatus = null)
    // {
    //     $builder = $this->db->table('varian_produk vp')
    //         ->select('
    //             vp.id_varian,
    //             vp.id_produk,
    //             vp.kode_sku,
    //             vp.warna,
    //             vp.ukuran,
    //             vp.stok_minimum,
    //             pr.nama_produk,
    //             k.id_kategori,
    //             k.nama_kategori,
    //             COALESCE(SUM(ps.jumlah), 0) as sisa_stok
    //         ')
    //         ->join('tb_produk pr', 'pr.id_produk = vp.id_produk')
    //         ->join('kategori_produk k', 'k.id_kategori = pr.id_kategori')
    //         ->join('pergerakan_stok ps', 'ps.id_varian = vp.id_varian', 'left')
    //         ->groupBy('vp.id_varian')
    //         ->orderBy('pr.nama_produk', 'ASC')
    //         ->orderBy("FIELD(vp.ukuran, 'S', 'M', 'L', 'XL', 'XXL')", '', false);

    //     // Terapkan filter Kategori jika dipilih
    //     if (!empty($filterKategori)) {
    //         $builder->where('k.id_kategori', $filterKategori);
    //     }

    //     // Terapkan filter Ukuran jika dipilih
    //     if (!empty($filterUkuran)) {
    //         $builder->where('vp.ukuran', $filterUkuran);
    //     }

    //     $hasil = $builder->get()->getResultArray();

    //     // Klasifikasi status otomatis & filter berdasarkan status stok
    //     $dataFinal = [];
    //     foreach ($hasil as $row) {
    //         $stok = (int) $row['sisa_stok'];
    //         $min  = (int) $row['stok_minimum'];

    //         if ($stok <= 0) {
    //             $row['status_stok'] = 'Habis';
    //         } elseif ($stok <= $min) {
    //             $row['status_stok'] = 'Menipis';
    //         } else {
    //             $row['status_stok'] = 'Aman';
    //         }

    //         // Jika user memfilter status tertentu, saring di sini
    //         if (!empty($filterStatus) && $row['status_stok'] !== $filterStatus) {
    //             continue;
    //         }

    //         $dataFinal[] = $row;
    //     }

    //     return $dataFinal;
    // }


    public function getStokPersediaan(
        $filterKategori = null,
        $filterUkuran = null,
        $filterStatus = null
    ) {
        $builder = $this->db->table('varian_produk vp')
            ->select("
            vp.id_varian,
            vp.id_produk,
            vp.kode_sku,
            vp.warna,
            vp.ukuran,
            vp.stok_minimum,
            pr.nama_produk,
            k.id_kategori,
            k.nama_kategori,

            COALESCE(SUM(
                CASE
                    WHEN ps.jumlah > 0 THEN ps.jumlah
                    ELSE 0
                END
            ), 0) AS barang_masuk,

            COALESCE(SUM(
                CASE
                    WHEN ps.jumlah < 0 THEN ABS(ps.jumlah)
                    ELSE 0
                END
            ), 0) AS barang_keluar,

            COALESCE(SUM(ps.jumlah), 0) AS stok_akhir
        ")
            ->join('tb_produk pr', 'pr.id_produk = vp.id_produk')
            ->join('kategori_produk k', 'k.id_kategori = pr.id_kategori')
            ->join(
                'pergerakan_stok ps',
                'ps.id_varian = vp.id_varian',
                'left'
            )
            ->groupBy('vp.id_varian')
            ->orderBy('pr.nama_produk', 'ASC')
            ->orderBy(
                "FIELD(vp.ukuran, 'S', 'M', 'L', 'XL', 'XXL')",
                '',
                false
            );

        if (!empty($filterKategori)) {
            $builder->where('k.id_kategori', $filterKategori);
        }

        if (!empty($filterUkuran)) {
            $builder->where('vp.ukuran', $filterUkuran);
        }

        $hasil = $builder->get()->getResultArray();

        $dataFinal = [];

        foreach ($hasil as $row) {

            $stok = (int) $row['stok_akhir'];
            $min = (int) $row['stok_minimum'];

            // Status stok
            if ($stok <= 0) {
                $row['status_stok'] = 'Habis';
            } elseif ($stok <= $min) {
                $row['status_stok'] = 'Menipis';
            } else {
                $row['status_stok'] = 'Normal';
            }

            // Stok awal belum dihitung karena perlu batas periode.
            $row['stok_awal'] = null;

            if (
                !empty($filterStatus) &&
                $row['status_stok'] !== $filterStatus
            ) {
                continue;
            }

            $dataFinal[] = $row;
        }

        return $dataFinal;
    }


    /**
     * Menghitung 4 indikator agregat untuk Kartu Ringkasan Atas (tanpa terpengaruh filter)
     */




    public function getRingkasanStok()
    {
        $semuaStok = $this->getStokPersediaan();

        $ringkasan = [
            'total_produk'  => 0,
            'total_fisik'   => 0,
            'stok_tersedia' => 0,
            'stok_menipis'  => 0,
            'stok_habis'    => 0,
        ];

        $produkUnik = [];

        foreach ($semuaStok as $item) {

            // Menggunakan nama kolom terbaru: stok_akhir
            $stok = (int) $item['stok_akhir'];
            $min  = (int) $item['stok_minimum'];

            // Menghitung produk unik
            $produkUnik[$item['id_produk']] = true;

            // Menghitung total stok fisik
            $ringkasan['total_fisik'] += max(0, $stok);

            // Menghitung kondisi stok
            if ($stok <= 0) {

                $ringkasan['stok_habis']++;
            } elseif ($stok <= $min) {

                $ringkasan['stok_menipis']++;
            } else {

                $ringkasan['stok_tersedia']++;
            }
        }

        $ringkasan['total_produk'] = count($produkUnik);

        return $ringkasan;
    }

    /**
     * Mengambil daftar kategori untuk filter laporan persediaan.
     */
    public function getKategoriPersediaan(): array
    {
        return $this->db->table('kategori_produk')
            ->select('id_kategori, nama_kategori')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();
    }


    // public function getRingkasanStok()
    // {
    //     $semuaStok = $this->getStokPersediaan();

    //     $ringkasan = [
    //         'total_sku'     => count($semuaStok),
    //         'total_fisik'   => 0,
    //         'stok_menipis'  => 0,
    //         'stok_habis'    => 0,
    //     ];

    //     foreach ($semuaStok as $item) {
    //         $stok = (int) $item['sisa_stok'];
    //         $ringkasan['total_fisik'] += max(0, $stok);

    //         if ($item['status_stok'] === 'Habis') {
    //             $ringkasan['stok_habis']++;
    //         } elseif ($item['status_stok'] === 'Menipis') {
    //             $ringkasan['stok_menipis']++;
    //         }
    //     }

    //     return $ringkasan;
    // }
}
