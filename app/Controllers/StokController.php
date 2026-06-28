<?php

namespace App\Controllers;

use App\Models\MutasiStokModel;

class StokController extends BaseController
{
    protected $mutasiModel;

    public function __construct()
    {
        $this->mutasiModel = new MutasiStokModel();
    }

    public function mutasi()
    {
        $mutasi = $this->mutasiModel->getWithBarang();

        $data = [
            'title'  => 'Mutasi Stok',
            'mutasi' => $mutasi,
        ];
        return view('stok/mutasi', $data);
    }
}
