<?php

namespace App\Controllers;

use App\Models\BarangMasukModel;
use App\Models\DetailBarangMasukModel;
use App\Models\BarangModel;
use App\Models\SupplierModel;
use App\Models\MutasiStokModel;

class BarangMasukController extends BaseController
{
    protected $barangMasukModel;
    protected $detailBarangMasukModel;
    protected $barangModel;
    protected $supplierModel;
    protected $mutasiStokModel;

    public function __construct()
    {
        $this->barangMasukModel = new BarangMasukModel();
        $this->detailBarangMasukModel = new DetailBarangMasukModel();
        $this->barangModel = new BarangModel();
        $this->supplierModel = new SupplierModel();
        $this->mutasiStokModel = new MutasiStokModel();
    }

    public function index()
    {
        $data = [
            'barangMasuk' => $this->barangMasukModel->getWithSupplier(),
            'title'       => 'Barang Masuk',
        ];
        return view('barang_masuk/index', $data);
    }

    public function create()
    {
        $data = [
            'suppliers' => $this->supplierModel->findAll(),
            'barang'    => $this->barangModel->where('is_active', 1)->findAll(),
            'title'     => 'Tambah Penerimaan Barang',
        ];
        return view('barang_masuk/create', $data);
    }

    public function store()
    {
        $rules = [
            'supplier_id'    => 'required|integer',
            'tanggal_masuk'  => 'required|valid_date',
            'keterangan'     => 'permit_empty',
            'barang_id'      => 'required|min_length[1]',
            'jumlah'         => 'required|min_length[1]',
            'harga_beli'     => 'required|min_length[1]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $barangIds     = $this->request->getPost('barang_id');
        $jumlahItems   = $this->request->getPost('jumlah');
        $hargaBeliItems = $this->request->getPost('harga_beli');

        if (empty($barangIds) || !is_array($barangIds)) {
            return redirect()->back()->withInput()->with('error', 'Minimal satu item harus ditambahkan.');
        }

        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        try {
            $totalNilai = 0;
            $details = [];

            for ($i = 0; $i < count($barangIds); $i++) {
                $jumlah = (int) $jumlahItems[$i];
                $hargaBeli = (float) $hargaBeliItems[$i];
                $subtotal = $jumlah * $hargaBeli;
                $totalNilai += $subtotal;

                $details[] = [
                    'barang_id'   => $barangIds[$i],
                    'jumlah'      => $jumlah,
                    'harga_beli'  => $hargaBeli,
                    'subtotal'    => $subtotal,
                ];
            }

            $headerData = [
                'supplier_id'   => $this->request->getPost('supplier_id'),
                'user_id'       => session()->get('user_id'),
                'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
                'total_nilai'   => $totalNilai,
                'keterangan'    => $this->request->getPost('keterangan'),
                'created_at'    => date('Y-m-d H:i:s'),
            ];

            $this->barangMasukModel->insert($headerData);
            $barangMasukId = $this->barangMasukModel->getInsertID();

            foreach ($details as $detail) {
                $detail['barang_masuk_id'] = $barangMasukId;
                $this->detailBarangMasukModel->insert($detail);

                $barang = $this->barangModel->find($detail['barang_id']);
                $stokSebelum = $barang['stok'];
                $stokSesudah = $stokSebelum + $detail['jumlah'];

                $this->barangModel->update($detail['barang_id'], [
                    'stok' => $stokSesudah,
                ]);

                $this->mutasiStokModel->insert([
                    'barang_id'       => $detail['barang_id'],
                    'jenis_mutasi'    => 'masuk',
                    'jumlah'          => $detail['jumlah'],
                    'stok_sebelum'    => $stokSebelum,
                    'stok_sesudah'    => $stokSesudah,
                    'referensi_tabel' => 'barang_masuk',
                    'referensi_id'    => $barangMasukId,
                    'keterangan'      => 'Penerimaan barang dari supplier',
                    'created_at'      => date('Y-m-d H:i:s'),
                ]);
            }

            $db->transComplete();

            return redirect()->to('/barang-masuk')->with('success', 'Penerimaan barang berhasil disimpan.');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan penerimaan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $barangMasuk = $this->barangMasukModel->getWithSupplierById($id);
        if (!$barangMasuk) {
            return redirect()->to('/barang-masuk')->with('error', 'Data penerimaan tidak ditemukan.');
        }

        $details = $this->detailBarangMasukModel->getByBarangMasukId($id);

        $data = [
            'barangMasuk' => $barangMasuk,
            'details'     => $details,
            'title'       => 'Detail Penerimaan Barang',
        ];
        return view('barang_masuk/show', $data);
    }
}
