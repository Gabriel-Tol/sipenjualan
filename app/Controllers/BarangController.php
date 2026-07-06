<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriBarangModel;

class BarangController extends BaseController
{
    protected $barangModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->kategoriModel = new KategoriBarangModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search');

        $builder = $this->barangModel->builder();
        $builder->select('barang.*, kategori_barang.nama_kategori');
        $builder->join('kategori_barang', 'kategori_barang.id = barang.kategori_id', 'left');
        $builder->where('barang.is_active', 1);

        if ($search) {
            $builder->groupStart();
            $builder->like('barang.nama_barang', $search);
            $builder->orLike('barang.kode_sku', $search);
            $builder->groupEnd();
        }

        $builder->orderBy('barang.id', 'DESC');

        $data = [
            'barang' => $builder->get()->getResultArray(),
            'title'  => 'Daftar Barang',
            'search' => $search ?? '',
        ];
        return view('barang/index', $data);
    }

    public function create()
    {
        $data = [
            'barang'    => [],
            'kategori'  => $this->kategoriModel->findAll(),
            'title'     => 'Tambah Barang',
        ];
        return view('barang/_form', $data);
    }

    public function store()
    {
        $rules = [
            'nama_barang'   => 'required|max_length[150]',
            'kategori_id'   => 'required|integer',
            'harga_beli'    => 'required|decimal|greater_than[0]',
            'harga_jual'    => 'required|decimal|greater_than[0]',
            'stok'          => 'required|integer|greater_than_equal_to[0]',
            'stok_minimum'  => 'required|integer|greater_than_equal_to[0]',
            'satuan'        => 'required|max_length[20]',
            'foto_barang'   => 'is_image[foto_barang]|max_size[foto_barang,2048]|ext_in[foto_barang,jpg,jpeg,png,webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $data = [
            'kode_sku'      => $this->barangModel->generateKodeSKU(),
            'nama_barang'   => $this->request->getPost('nama_barang'),
            'kategori_id'   => $this->request->getPost('kategori_id'),
            'harga_beli'    => $this->request->getPost('harga_beli'),
            'harga_jual'    => $this->request->getPost('harga_jual'),
            'stok'          => $this->request->getPost('stok'),
            'stok_minimum'  => $this->request->getPost('stok_minimum'),
            'satuan'        => $this->request->getPost('satuan'),
            'is_active'     => 1,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $file = $this->request->getFile('foto_barang');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = time() . '_' . $file->getRandomName();
            $file->move('assets/uploads/barang', $newName);

            $image = \Config\Services::image()
                ->withFile('assets/uploads/barang/' . $newName)
                ->fit(500, 500, 'center')
                ->save('assets/uploads/barang/' . $newName);

            $data['foto_barang'] = 'assets/uploads/barang/' . $newName;
        }

        $this->barangModel->save($data);
        return redirect()->to('/barang')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        $kategori = $this->kategoriModel->find($barang['kategori_id']);

        $data = [
            'barang'   => $barang,
            'kategori' => $kategori,
            'title'    => 'Detail Barang',
        ];
        return view('barang/show', $data);
    }

    public function edit($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        $data = [
            'barang'   => $barang,
            'kategori' => $this->kategoriModel->findAll(),
            'title'    => 'Edit Barang',
        ];
        return view('barang/_form', $data);
    }

    public function update($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        $rules = [
            'nama_barang'   => 'required|max_length[150]',
            'kategori_id'   => 'required|integer',
            'harga_beli'    => 'required|decimal|greater_than[0]',
            'harga_jual'    => 'required|decimal|greater_than[0]',
            'stok'          => 'required|integer|greater_than_equal_to[0]',
            'stok_minimum'  => 'required|integer|greater_than_equal_to[0]',
            'satuan'        => 'required|max_length[20]',
            'foto_barang'   => 'is_image[foto_barang]|max_size[foto_barang,2048]|ext_in[foto_barang,jpg,jpeg,png,webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $data = [
            'nama_barang'   => $this->request->getPost('nama_barang'),
            'kategori_id'   => $this->request->getPost('kategori_id'),
            'harga_beli'    => $this->request->getPost('harga_beli'),
            'harga_jual'    => $this->request->getPost('harga_jual'),
            'stok'          => $this->request->getPost('stok'),
            'stok_minimum'  => $this->request->getPost('stok_minimum'),
            'satuan'        => $this->request->getPost('satuan'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $file = $this->request->getFile('foto_barang');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($barang['foto_barang'] && file_exists($barang['foto_barang'])) {
                unlink($barang['foto_barang']);
            }

            $newName = time() . '_' . $file->getRandomName();
            $file->move('assets/uploads/barang', $newName);

            $image = \Config\Services::image()
                ->withFile('assets/uploads/barang/' . $newName)
                ->fit(500, 500, 'center')
                ->save('assets/uploads/barang/' . $newName);

            $data['foto_barang'] = 'assets/uploads/barang/' . $newName;
        }

        $this->barangModel->update($id, $data);
        return redirect()->to('/barang')->with('success', 'Barang berhasil diperbarui.');
    }

    public function delete($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        if ($barang['foto_barang'] && file_exists($barang['foto_barang'])) {
            unlink($barang['foto_barang']);
        }

        $this->barangModel->delete($id);
        return redirect()->to('/barang')->with('success', 'Barang berhasil dihapus.');
    }

    public function search()
    {
        $keyword = $this->request->getGet('q') ?? '';
        if (empty($keyword)) {
            return $this->response->setJSON([]);
        }
        $results = $this->barangModel->search($keyword);
        return $this->response->setJSON($results);
    }
}
