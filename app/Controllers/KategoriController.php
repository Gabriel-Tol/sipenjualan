<?php

namespace App\Controllers;

use App\Models\KategoriBarangModel;

class KategoriController extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriBarangModel();
    }

    public function index()
    {
        $data = [
            'kategori' => $this->kategoriModel->findAll(),
            'title'    => 'Daftar Kategori',
        ];
        return view('kategori/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Kategori'];
        return view('kategori/_form', $data);
    }

    public function store()
    {
        $rules = [
            'nama_kategori' => 'required|min_length[2]|max_length[100]|is_unique[kategori_barang.nama_kategori]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $this->kategoriModel->save([
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $data = [
            'kategori' => $kategori,
            'title'    => 'Edit Kategori',
        ];
        return view('kategori/_form', $data);
    }

    public function update($id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'nama_kategori' => "required|min_length[2]|max_length[100]|is_unique[kategori_barang.nama_kategori,id,{$id}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $used = \Config\Database::connect()->table('barang')->where('kategori_id', $id)->countAllResults();
        if ($used > 0) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh barang.');
        }

        $this->kategoriModel->delete($id);
        return redirect()->to('/kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}
