<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangKeluarModel extends Model
{
    protected $table            = 'transaksi_keluar';
    protected $primaryKey       = 'id_transaksi_keluar';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_saluran',
        'nomor_pesanan',
        'no_resi',
        'tanggal_keluar',
        'tujuan_pengiriman',
        'status_transaksi',
        'keterangan',
        'id_pengguna'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'waktu_dibuat';
    protected $updatedField  = '';

    /**
     * Mengambil seluruh transaksi keluar beserta detail barang.
     */
    public function getBarangKeluarLengkap()
    {
        return $this->db->table('transaksi_keluar tk')
            ->select('
                tk.id_transaksi_keluar,
                tk.nomor_pesanan,
                tk.no_resi,
                tk.tanggal_keluar,
                tk.tujuan_pengiriman,
                tk.status_transaksi,
                tk.keterangan,
                tk.id_pengguna,

                sp.nama_saluran,

                dtk.id_detail_keluar,
                dtk.jumlah,
                dtk.harga_jual,

                vp.id_varian,
                vp.kode_sku,
                vp.warna,
                vp.ukuran,

                pr.nama_produk,
                k.nama_kategori,

                COALESCE(pg.nama_lengkap, pg.username, "-") AS nama_admin
            ')
            ->join(
                'saluran_penjualan sp',
                'sp.id_saluran = tk.id_saluran',
                'left'
            )
            ->join(
                'detail_transaksi_keluar dtk',
                'dtk.id_transaksi_keluar = tk.id_transaksi_keluar',
                'left'
            )
            ->join(
                'varian_produk vp',
                'vp.id_varian = dtk.id_varian',
                'left'
            )
            ->join(
                'tb_produk pr',
                'pr.id_produk = vp.id_produk',
                'left'
            )
            ->join(
                'kategori_produk k',
                'k.id_kategori = pr.id_kategori',
                'left'
            )
            ->join(
                'pengguna pg',
                'pg.id_pengguna = tk.id_pengguna',
                'left'
            )
            ->orderBy('tk.tanggal_keluar', 'DESC')
            ->orderBy('tk.id_transaksi_keluar', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Mengambil statistik barang keluar.
     */
    public function getStatistikBarangKeluar()
    {
        $db = $this->db;

        return [
            'total_transaksi' => $db->table('transaksi_keluar')
                ->countAllResults(),

            'total_barang' => $db->table('detail_transaksi_keluar')
                ->selectSum('jumlah')
                ->get()
                ->getRow()->jumlah ?? 0,

            'transaksi_hari_ini' => $db->table('transaksi_keluar')
                ->where('DATE(tanggal_keluar)', date('Y-m-d'))
                ->countAllResults(),

            'transaksi_bulan' => $db->table('transaksi_keluar')
                ->where('MONTH(tanggal_keluar)', date('m'))
                ->where('YEAR(tanggal_keluar)', date('Y'))
                ->countAllResults()
        ];
    }

    public function getRingkasanBarangKeluar()
    {
        $db = $this->db;

        $hariIni = date('Y-m-d');
        $bulanIni = date('Y-m');

        // Total seluruh transaksi
        $totalTransaksi = $db->table('transaksi_keluar')
            ->countAllResults();

        // Total jumlah barang keluar
        $totalBarang = $db->table('detail_transaksi_keluar')
            ->selectSum('jumlah')
            ->get()
            ->getRowArray();

        // Transaksi hari ini
        $transaksiHariIni = $db->table('transaksi_keluar')
            ->where('DATE(tanggal_keluar)', $hariIni)
            ->countAllResults();

        // Transaksi bulan ini
        $transaksiBulanIni = $db->table('transaksi_keluar')
            ->where('DATE_FORMAT(tanggal_keluar, "%Y-%m") =', $bulanIni)
            ->countAllResults();

        return [
            'total_transaksi'    => $totalTransaksi,
            'total_barang'       => (int) ($totalBarang['jumlah'] ?? 0),
            'transaksi_hari_ini' => $transaksiHariIni,
            'transaksi_bulan'    => $transaksiBulanIni
        ];
    }

    /**
     * Mengambil kategori untuk filter.
     */
    public function getKategoriBarangKeluar()
    {
        return $this->db->table('kategori_produk')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Auto-generate kode transaksi.
     */
    public function generateKodeTransaksi()
    {
        $tanggal = date('Ymd');
        $prefix  = 'BK-' . $tanggal . '-';

        $last = $this->like('nomor_pesanan', $prefix, 'after')
            ->orderBy('id_transaksi_keluar', 'DESC')
            ->first();

        $urutan = 1;

        if ($last) {
            $lastNumber = (int) substr($last['nomor_pesanan'], -3);
            $urutan = $lastNumber + 1;
        }

        return $prefix . str_pad($urutan, 3, '0', STR_PAD_LEFT);
    }
}
