<?php

namespace App\Controllers\OwnerController;

use App\Controllers\BaseController;
use App\Models\StokPersediaanModel;

class LaporanPersediaanController extends BaseController
{
    public function laporan_persediaan()
    {
        $stokModel = new StokPersediaanModel();

        $data = [
            'ringkasan'  => $stokModel->getRingkasanStok(),
            'kategori'   => $stokModel->getKategoriPersediaan(),
            'persediaan' => $stokModel->getStokPersediaan()
        ];

        return view('Owner/laporan_persediaan/index', $data);
    }
}
