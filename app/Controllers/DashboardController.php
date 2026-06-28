<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriBarangModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $kategoriModel = new KategoriBarangModel();

        $data = [
            'title'           => 'Dashboard',
            'totalBarang'     => $barangModel->getBarangCount(),
            'stokKritisCount' => $barangModel->getStokKritisCount(),
            'stokKritis'      => $barangModel->getStokKritis(),
            'kategoriCount'   => $kategoriModel->getKategoriCount(),
        ];

        return view('dashboard/index', $data);
    }
}