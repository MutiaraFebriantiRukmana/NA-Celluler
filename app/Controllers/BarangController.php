<?php

namespace App\Controllers;

use App\Models\BarangModel;
use CodeIgniter\Controller; 

class BarangController extends BaseController 
{
    protected $barangModel;
    protected $validation; 

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->validation = \Config\Services::validation(); 
        helper(['form', 'url']); 
    }

    public function index()
    {
        $data = [
            'title'      => 'Daftar Stok Barang | NA Celluler',
            'barang'     => $this->barangModel->findAll(),
            'validation' => $this->validation,
            'role'       => session()->get('role') 
        ];
        
        return view('barang/index', $data);
    }

    public function getStokMenipis($batas = 10)
    {
        // Query builder
        $data = $this->barangModel
                    ->where('jumlah_stok <', $batas)
                    ->where('jumlah_stok >', 0) 
                    ->orderBy('jumlah_stok', 'ASC')
                    ->findAll(5); 

        // Contoh return JSON 
        return $this->response->setJSON($data);
    }
    
    // CREATE
    public function store()
    {
        // pembatasan role
        if (session()->get('role') !== 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak! Owner hanya boleh melihat data.');
        }

        // Ambil rules dari Model
        $rules = $this->barangModel->getValidationRules();
        $messages = $this->barangModel->getValidationMessages();

        // Menjalankan validasi
        if (!$this->validate($rules, $messages)) {
            return redirect()->to('/barang')->withInput()->with('errors', $this->validator->getErrors());
        }

        // Menyiapkan Data
        $data = [
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'harga_beli'  => $this->request->getPost('harga_beli'),
            'harga_jual'  => $this->request->getPost('harga_jual'),
            'jumlah_stok' => $this->request->getPost('jumlah_stok'),
        ];

        // Menyimpan
        $this->barangModel->save($data); 
        session()->setFlashdata('pesan', 'Data barang berhasil ditambahkan!');
        return redirect()->to('/barang');
    }

    // UPDATE
    public function update($id_barang)
    {
        // pembatasan role
        if (session()->get('role') !== 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak! Owner hanya boleh melihat data.');
        }
        // mengambil rules dasar
        $rules = $this->barangModel->getValidationRules();
        $messages = $this->barangModel->getValidationMessages();

        // Modifikasi Rule 'is_unique' untuk meng-Update
        $rules['kode_barang'] = 'required|max_length[100]|is_unique[barang.kode_barang,id_barang,' . $id_barang . ']';

        // Set Rules Baru
        $this->validation->setRules($rules, $messages);

        // Menjalankan Validasi
        if (!$this->validation->withRequest($this->request)->run()) {
            return redirect()->to('/barang')->withInput()->with('errors', $this->validation->getErrors());
        }

        // Menyiapkan Data
        $data = [
            'id_barang'   => $id_barang, 
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'harga_beli'  => $this->request->getPost('harga_beli'),
            'harga_jual'  => $this->request->getPost('harga_jual'),
            'jumlah_stok' => $this->request->getPost('jumlah_stok'),
        ];

        // Menyimpan
        $this->barangModel->save($data);

        session()->setFlashdata('pesan', 'Data barang berhasil diperbarui!');
        return redirect()->to('/barang'); 
    }

    // DELETE
    public function delete($id_barang)
    {
        // membatasi role
        if (session()->get('role') !== 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak! Owner hanya boleh melihat data.');
        }
        $this->barangModel->delete($id_barang);
        
        session()->setFlashdata('pesan', 'Data barang berhasil dihapus!');
        return redirect()->to('/barang');
    }

    // FITUR DOWNLOAD EXCEL
    public function export()
    {
        $data = [
            'barang' => $this->barangModel->findAll(),
            'tgl'    => date('d F Y')
        ];

        // Memberitahu browser bahwa ini adalah file Excel
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Stok_Barang_" . date('Y-m-d') . ".xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        // Memanggil view khusus cetak
        return view('barang/export_excel', $data);
    }
}