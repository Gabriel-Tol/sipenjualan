<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class SupplierController extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $data = [
            'supplier' => $this->supplierModel->orderBy('id', 'DESC')->findAll(),
            'title'    => 'Daftar Supplier',
        ];
        return view('supplier/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Supplier'];
        return view('supplier/_form', $data);
    }

    public function store()
    {
        $rules = [
            'nama_supplier' => 'required|max_length[150]',
            'alamat'        => 'max_length[255]',
            'no_telepon'    => 'max_length[20]',
            'nama_kontak'   => 'max_length[100]',
            'email'         => 'permit_empty|valid_email|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $this->supplierModel->save([
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'alamat'        => $this->request->getPost('alamat'),
            'no_telepon'    => $this->request->getPost('no_telepon'),
            'nama_kontak'   => $this->request->getPost('nama_kontak'),
            'email'         => $this->request->getPost('email'),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            return redirect()->to('/supplier')->with('error', 'Supplier tidak ditemukan.');
        }

        $data = [
            'supplier' => $supplier,
            'title'    => 'Edit Supplier',
        ];
        return view('supplier/_form', $data);
    }

    public function update($id)
    {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            return redirect()->to('/supplier')->with('error', 'Supplier tidak ditemukan.');
        }

        $rules = [
            'nama_supplier' => 'required|max_length[150]',
            'alamat'        => 'max_length[255]',
            'no_telepon'    => 'max_length[20]',
            'nama_kontak'   => 'max_length[100]',
            'email'         => 'permit_empty|valid_email|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $this->supplierModel->update($id, [
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'alamat'        => $this->request->getPost('alamat'),
            'no_telepon'    => $this->request->getPost('no_telepon'),
            'nama_kontak'   => $this->request->getPost('nama_kontak'),
            'email'         => $this->request->getPost('email'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function delete($id)
    {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            return redirect()->to('/supplier')->with('error', 'Supplier tidak ditemukan.');
        }

        if ($this->supplierModel->isUsed($id)) {
            return redirect()->to('/supplier')->with('error', 'Supplier tidak bisa dihapus karena masih digunakan oleh data barang masuk.');
        }

        $this->supplierModel->delete($id);
        return redirect()->to('/supplier')->with('success', 'Supplier berhasil dihapus.');
    }
}
