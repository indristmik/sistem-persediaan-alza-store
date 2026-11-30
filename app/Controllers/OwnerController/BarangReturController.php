<?php

namespace App\Controllers\OwnerController;

use App\Controllers\BaseController;
use App\Models\BarangReturModel;

class BarangReturController extends BaseController
{
    protected $barangReturModel;

    public function __construct()
    {
        $this->barangReturModel = new BarangReturModel();
    }

    public function barang_retur()
    {
        $data = [
            'barangRetur'       => $this->barangReturModel->getBarangReturLengkap(),
            'statistik'         => $this->barangReturModel->getStatistikRetur(),
            'statistikSaluran'  => $this->barangReturModel->getStatistikReturPerSaluran(),
            'retur_hari_ini' => $this->barangReturModel->getReturHariIni(),
        ];

        return view('Owner/barang_retur/index', $data);
    }
}
