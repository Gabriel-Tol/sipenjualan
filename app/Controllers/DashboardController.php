<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriBarangModel;
use App\Models\TransaksiModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $kategoriModel = new KategoriBarangModel();
        $transaksiModel = new TransaksiModel();

        $data = [
            'title'             => 'Dashboard',
            'totalBarang'       => $barangModel->getBarangCount(),
            'stokKritisCount'   => $barangModel->getStokKritisCount(),
            'stokKritis'        => $barangModel->getStokKritis(),
            'kategoriCount'     => $kategoriModel->getKategoriCount(),
            'recentBarang'      => $barangModel->getRecentBarang(5),
            'transaksiHariIni'  => $transaksiModel->getTransaksiHariIni(),
            'penjualanHariIni'  => $transaksiModel->getPenjualanHariIni(),
        ];

        return view('dashboard/index', $data);
    }
}