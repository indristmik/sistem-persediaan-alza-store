<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangReturModel extends Model
{
    protected $table            = 'tb_retur_barang';
    protected $primaryKey       = 'id_retur';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'nomor_retur',
        'id_saluran',
        'id_transaksi_keluar',
        'id_varian',
        'jumlah_retur',
        'kategori_retur',
        'tindak_lanjut',
        'alasan',
        'tanggal_retur',
        'id_pengguna'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'waktu_dibuat';
    protected $updatedField  = '';

    /**
     * Mengambil data retur lengkap.
     */
    public function getBarangReturLengkap(): array
    {
        return $this->db->table('tb_retur_barang rb')
            ->select('
                rb.*,
                sp.nama_saluran,
                tk.nomor_pesanan,
                tk.no_resi,
                pr.nama_produk,
                vp.kode_sku,
                vp.ukuran,
                vp.warna,
                pg.nama_lengkap AS nama_pengguna
            ')
            ->join(
                'saluran_penjualan sp',
                'sp.id_saluran = rb.id_saluran',
                'left'
            )
            ->join(
                'transaksi_keluar tk',
                'tk.id_transaksi_keluar = rb.id_transaksi_keluar',
                'left'
            )
            ->join(
                'varian_produk vp',
                'vp.id_varian = rb.id_varian',
                'left'
            )
            ->join(
                'tb_produk pr',
                'pr.id_produk = vp.id_produk',
                'left'
            )
            ->join(
                'pengguna pg',
                'pg.id_pengguna = rb.id_pengguna',
                'left'
            )
            ->orderBy('rb.tanggal_retur', 'DESC')
            ->orderBy('rb.id_retur', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Statistik barang retur.
     */
    public function getStatistikRetur(): array
    {
        $builder = $this->db->table('tb_retur_barang');

        $total = $builder->countAllResults();

        $pelanggan = $this->db->table('tb_retur_barang')
            ->where('kategori_retur', 'Pelanggan')
            ->countAllResults();

        $supplier = $this->db->table('tb_retur_barang')
            ->where('kategori_retur', 'Supplier')
            ->countAllResults();

        return [
            'total_retur'     => $total,
            'retur_pelanggan' => $pelanggan,
            'retur_supplier'  => $supplier,
        ];
    }

    public function getStatistikReturPerSaluran(): array
    {
        return $this->db->table('saluran_penjualan sp')
            ->select('
            sp.id_saluran,
            sp.nama_saluran,
            COUNT(rb.id_retur) AS total_retur
        ')
            ->join(
                'tb_retur_barang rb',
                'rb.id_saluran = sp.id_saluran',
                'left'
            )
            ->where('sp.status', 'Aktif')
            ->groupBy('sp.id_saluran, sp.nama_saluran')
            ->orderBy('sp.id_saluran', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Menghitung transaksi retur hari ini.
     */
    public function getReturHariIni(): int
    {
        return $this->db->table('tb_retur_barang')
            ->where('DATE(tanggal_retur)', date('Y-m-d'), false)
            ->countAllResults();
    }

    /**
     * Generate nomor retur otomatis.
     */
    public function generateKodeRetur(): string
    {
        $tanggal = date('Ymd');
        $prefix = 'RT-' . $tanggal . '-';

        $last = $this->like('nomor_retur', $prefix, 'after')
            ->orderBy('id_retur', 'DESC')
            ->first();

        $urutan = 1;

        if ($last) {
            $lastNumber = (int) substr($last['nomor_retur'], -3);
            $urutan = $lastNumber + 1;
        }

        return $prefix . str_pad($urutan, 3, '0', STR_PAD_LEFT);
    }
}
