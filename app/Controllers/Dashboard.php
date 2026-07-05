<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ProdukModel;
use CodeIgniter\Controller;

class Dashboard extends BaseController
{
    protected $produkModel;
    protected $session;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        $idUserAktif = session()->get('id_user');
        $semuaProduk = $this->produkModel->where('id_user', $idUserAktif)->findAll();

        $totalJenis  = count($semuaProduk);
        $totalStok   = 0;
        $totalAset   = 0;

        foreach ($semuaProduk as $p) {
            $totalStok += $p['stok'];
            $totalAset += ($p['harga'] * $p['stok']);
        }

        $data = [
            'title'      => 'Dashboard - iStore',
            'username'   => $this->session->get('nama_lengkap'),
            'total_jenis' => $totalJenis,
            'total_stok' => $totalStok,
            'total_aset' => $totalAset,
            'produk_terbaru' => $this->produkModel->where('id_user', $idUserAktif)->orderBy('id', 'DESC')->findAll(3)
        ];

        return view('dashboard', $data);
    }
}
