<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;
use App\Models\MutasiStokModel;

class TransaksiController extends BaseController
{
    protected $barangModel;
    protected $transaksiModel;
    protected $detailModel;
    protected $mutasiModel;

    public function __construct()
    {
        $this->barangModel      = new BarangModel();
        $this->transaksiModel   = new TransaksiModel();
        $this->detailModel      = new DetailTransaksiModel();
        $this->mutasiModel      = new MutasiStokModel();
    }

    public function pos()
    {
        $barang = $this->barangModel
            ->where('is_active', 1)
            ->where('stok >', 0)
            ->orderBy('nama_barang', 'ASC')
            ->findAll();

        $data = [
            'title'  => 'Transaksi Penjualan',
            'barang' => $barang,
        ];
        return view('transaksi/pos', $data);
    }

    public function index()
    {
        $transaksi = $this->transaksiModel
            ->select('transaksi.*, users.username as kasir')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->orderBy('transaksi.id', 'DESC')
            ->findAll();

        $data = [
            'title'      => 'Riwayat Transaksi',
            'transaksi'  => $transaksi,
        ];
        return view('transaksi/index', $data);
    }

    public function show($id)
    {
        $trx = $this->transaksiModel
            ->select('transaksi.*, users.username as kasir')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('transaksi.id', $id)
            ->first();

        if (!$trx) {
            return redirect()->to('/transaksi')->with('error', 'Transaksi tidak ditemukan.');
        }

        $items = $this->detailModel->getByTransaksiId($id);

        $data = [
            'title' => 'Detail Transaksi',
            'trx'   => $trx,
            'items' => $items,
        ];
        return view('transaksi/show', $data);
    }

    public function store()
    {
        $json = $this->request->getJSON(true);
        if (!$json) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Data tidak valid.',
            ]);
        }

        $items       = $json['items'] ?? [];
        $diskon      = (float) ($json['diskon'] ?? 0);
        $uangDiterima= (float) ($json['uang_diterima'] ?? 0);
        $catatan     = $json['catatan'] ?? '';

        if (empty($items)) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Keranjang kosong.',
            ]);
        }

        if ($uangDiterima <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Uang diterima harus lebih dari 0.',
            ]);
        }

        $db = \Config\Database::connect();
        $db->transException(true);
        $db->transStart();

        try {
            $totalHarga = 0;
            $detailRows = [];

            foreach ($items as $item) {
                $barang = $this->barangModel->find($item['barang_id']);
                if (!$barang) {
                    throw new \Exception("Barang ID {$item['barang_id']} tidak ditemukan.");
                }

                $jumlah = (int) $item['jumlah'];
                if ($jumlah <= 0) {
                    throw new \Exception("Jumlah barang '{$barang['nama_barang']}' harus lebih dari 0.");
                }

                if ($barang['stok'] < $jumlah) {
                    throw new \Exception("Stok '{$barang['nama_barang']}' tidak cukup. Stok tersedia: {$barang['stok']}.");
                }

                $hargaJual = (float) $barang['harga_jual'];
                $subtotal  = $hargaJual * $jumlah;
                $totalHarga += $subtotal;

                $detailRows[] = [
                    'barang_id'    => $barang['id'],
                    'nama_barang'  => $barang['nama_barang'],
                    'harga_satuan' => $hargaJual,
                    'jumlah'       => $jumlah,
                    'subtotal'     => $subtotal,
                ];
            }

            $totalBayar = $totalHarga - $diskon;
            if ($totalBayar < 0) $totalBayar = 0;
            $kembalian = $uangDiterima - $totalBayar;

            if ($kembalian < 0) {
                throw new \Exception('Uang diterima kurang dari total bayar.');
            }

            $noTransaksi = $this->transaksiModel->generateNoTransaksi();
            $userId = session()->get('user')->id ?? 1;
            $now = date('Y-m-d H:i:s');

            $trxId = $this->transaksiModel->insert([
                'no_transaksi'      => $noTransaksi,
                'user_id'           => $userId,
                'tanggal_transaksi' => $now,
                'total_harga'       => $totalHarga,
                'diskon'            => $diskon,
                'total_bayar'       => $totalBayar,
                'uang_diterima'     => $uangDiterima,
                'kembalian'         => $kembalian,
                'catatan'           => $catatan,
                'created_at'        => $now,
            ]);

            foreach ($detailRows as $row) {
                $row['transaksi_id'] = $trxId;
                $this->detailModel->insert($row);

                $barang = $this->barangModel->find($row['barang_id']);
                $stokSebelum = (int) $barang['stok'];
                $stokSesudah = $stokSebelum - $row['jumlah'];

                $this->barangModel->update($row['barang_id'], [
                    'stok' => $stokSesudah,
                ]);

                $this->mutasiModel->recordMutasi(
                    $row['barang_id'],
                    'keluar',
                    $row['jumlah'],
                    $stokSebelum,
                    $stokSesudah,
                    'transaksi',
                    $trxId,
                    "Penjualan {$noTransaksi}"
                );
            }

            $db->transComplete();

            return $this->response->setJSON([
                'success'    => true,
                'message'    => 'Transaksi berhasil disimpan.',
                'transaksi_id' => $trxId,
                'no_transaksi' => $noTransaksi,
                'redirect'   => "/transaksi/{$trxId}",
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function notaPdf($id)
    {
        $trx = $this->transaksiModel
            ->select('transaksi.*, users.username as kasir')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('transaksi.id', $id)
            ->first();

        if (!$trx) {
            return redirect()->to('/transaksi')->with('error', 'Transaksi tidak ditemukan.');
        }

        $items = $this->detailModel->getByTransaksiId($id);

        $html = view('transaksi/nota_pdf', [
            'trx'   => $trx,
            'items' => $items,
        ]);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'portrait');
        $dompdf->render();
        $dompdf->stream("nota_{$trx['no_transaksi']}.pdf", ['Attachment' => false]);
    }
}
