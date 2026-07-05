<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ProdukModel;
use CodeIgniter\Controller;

class Produk extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        $idUserAktif = session()->get('id_user');

        $data = [
            'title'  => 'Kelola Produk - iStore',
            'produk' => $this->produkModel->where('id_user', $idUserAktif)->findAll()
        ];
        return view('produk/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Produk Baru - iStore',
            'validation' => \Config\Services::validation()
        ];
        return view('produk/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_produk' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'foto'        => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $fileFoto->getRandomName();
        $fileFoto->move(FCPATH . 'uploads', $namaFoto);

        $this->produkModel->save([
            'id_user'     => session()->get('id_user'),
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'foto'        => $namaFoto
        ]);

        return redirect()->to('/produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $idUserAktif = session()->get('id_user');
        $produk = $this->produkModel->where('id', $id)->where('id_user', $idUserAktif)->first();

        if (!$produk) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan atau bukan milik Anda.');
        }

        $data = [
            'title'      => 'Ubah Info Produk - iStore',
            'produk'     => $produk,
            'validation' => \Config\Services::validation()
        ];
        return view('produk/edit', $data);
    }

    public function update($id)
    {
        $produkLama = $this->produkModel->find($id);

        $rules = [
            'nama_produk' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'foto'        => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $produkLama['foto'];

        if ($fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads', $namaFoto);

            if (file_exists(FCPATH . 'uploads/' . $produkLama['foto'])) {
                unlink(FCPATH . 'uploads/' . $produkLama['foto']);
            }
        }

        $this->produkModel->update($id, [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'foto'        => $namaFoto
        ]);

        return redirect()->to('/produk')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $produk = $this->produkModel->find($id);

        if (file_exists(FCPATH . 'uploads/' . $produk['foto'])) {
            unlink(FCPATH . 'uploads/' . $produk['foto']);
        }

        $this->produkModel->delete($id);
        return redirect()->to('/produk')->with('success', 'Produk berhasil dihapus.');
    }

    public function previewExcel()
    {
        $idUserAktif = session()->get('id_user');
        $data = [
            'title'  => 'Pratinjau Lembar Kerja Excel - iStore',
            'produk' => $this->produkModel->where('id_user', $idUserAktif)->findAll()
        ];
        return view('produk/preview_excel', $data);
    }

    public function exportExcel()
    {
        $idUserAktif = session()->get('id_user');
        $produk = $this->produkModel->where('id_user', $idUserAktif)->findAll();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'No')
            ->setCellValue('B1', 'Nama Produk')
            ->setCellValue('C1', 'Harga Satuan')
            ->setCellValue('D1', 'Stok Gudang')
            ->setCellValue('E1', 'Total Nilai Aset');

        $rowNum = 2;
        foreach ($produk as $key => $row) {
            $sheet->setCellValue('A' . $rowNum, $key + 1)
                ->setCellValue('B' . $rowNum, $row['nama_produk'])
                ->setCellValue('C' . $rowNum, $row['harga'])
                ->setCellValue('D' . $rowNum, $row['stok'])
                ->setCellValue('E' . $rowNum, $row['harga'] * $row['stok']);
            $rowNum++;
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Laporan_Inventaris_iStore.xlsx"');
        $writer->save('php://output');
        exit;
    }

    public function exportPdf()
    {
        $idUserAktif = session()->get('id_user');
        $data['produk'] = $this->produkModel->where('id_user', $idUserAktif)->findAll();
        $html = view('produk/cetak_pdf', $data);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream("Laporan_Inventaris_iStore.pdf", ["Attachment" => false]);
        exit;
    }

    public function cetak()
    {
        $idUserAktif = session()->get('id_user');
        $data['produk'] = $this->produkModel->where('id_user', $idUserAktif)->findAll();

        return view('produk/cetak_print', $data);
    }
}
