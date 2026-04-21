<?php

namespace App\Controllers;

use App\Models\LaporanModel;
use App\Models\BarangModel;
use CodeIgniter\Controller;
use Dompdf\Dompdf;
use Dompdf\Options;

class LaporanController extends BaseController 
{
    protected $laporanModel;
    protected $barangModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanModel();
        $this->barangModel = new BarangModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $laporan = $this->laporanModel
            ->select('laporan.*, barang.nama_barang, barang.kode_barang, barang.harga_beli') 
            ->join('barang', 'barang.id_barang = laporan.id_barang', 'left') 
            ->orderBy('laporan.tanggal_laporan', 'DESC')
            ->orderBy('laporan.created_at', 'DESC')
            ->findAll();

        $data = [
            'title'       => 'Laporan Penjualan Harian | NA Celluler',
            'laporan'     => $laporan,
            'barang_list' => $this->barangModel->findAll(),
            'validation'  => \Config\Services::validation(),
            'role'        => session()->get('role') 
        ];

        return view('laporan/index', $data);
    }

    // FUNCTION getDataGrafik
    public function getDataGrafik()
    {
        $data = $this->laporanModel
            ->select("DATE_FORMAT(tanggal_laporan, '%b') as bulan") 
            ->selectSum('jumlah_terjual', 'qty')
            ->selectSum('total_penjualan', 'omset')
            ->select('(SUM(total_penjualan) * 0.3) as profit') 
            ->groupBy("DATE_FORMAT(tanggal_laporan, '%Y-%m')")
            ->orderBy("tanggal_laporan", 'ASC')
            ->findAll();

        return $this->response->setJSON($data); 
    }

    // STORE 
    public function store()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $rules = [
            'id_barang'      => 'required|integer',
            'jumlah_terjual' => 'required|integer|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/laporan')->withInput()->with('errors', $this->validator->getErrors());
        }

        $id_barang      = $this->request->getPost('id_barang');
        $jumlah_terjual = (int)$this->request->getPost('jumlah_terjual');
        $tanggal        = $this->request->getPost('tanggal_laporan') ?? date('Y-m-d');

        $barang = $this->barangModel->find($id_barang);

        if (!$barang) {
            session()->setFlashdata('error', 'Barang tidak ditemukan.');
            return redirect()->to('/laporan')->withInput();
        }

        if ($barang['jumlah_stok'] < $jumlah_terjual) {
            session()->setFlashdata('error', 'Stok barang tidak cukup! Tersedia: ' . $barang['jumlah_stok']);
            return redirect()->to('/laporan')->withInput();
        }

        $harga_jual      = (float)$barang['harga_jual'];
        $total_penjualan = $harga_jual * $jumlah_terjual;

        $dataLaporan = [
            'tanggal_laporan' => $tanggal,
            'id_barang'       => $id_barang,
            'jumlah_terjual'  => $jumlah_terjual,
            'harga_satuan'    => $harga_jual,
            'total_penjualan' => $total_penjualan,
        ];

        $this->laporanModel->save($dataLaporan);

        $new_stok = $barang['jumlah_stok'] - $jumlah_terjual;
        $this->barangModel->update($id_barang, ['jumlah_stok' => $new_stok]);

        session()->setFlashdata('pesan', 'Transaksi berhasil dicatat.');
        return redirect()->to('/laporan');
    }

    // UPDATE
    public function update($id_laporan)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $rules = [
            'id_barang'      => 'required|integer',
            'jumlah_terjual' => 'required|integer|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/laporan')->withInput()->with('errors', $this->validator->getErrors());
        }

        $laporanLama = $this->laporanModel->find($id_laporan);
        if (!$laporanLama) {
             session()->setFlashdata('error', 'Data laporan tidak ditemukan.');
             return redirect()->to('/laporan');
        }

        $idBarangLama = $laporanLama['id_barang'];
        $jumlahLama   = (int)$laporanLama['jumlah_terjual'];

        $idBarangBaru = $this->request->getPost('id_barang');
        $jumlahBaru   = (int)$this->request->getPost('jumlah_terjual');

        // Kembalikan Stok Lama
        $barangLama = $this->barangModel->find($idBarangLama);
        if ($barangLama) {
            $stokSementara = $barangLama['jumlah_stok'] + $jumlahLama;
            $this->barangModel->update($idBarangLama, ['jumlah_stok' => $stokSementara]);
        }

        // Cek Barang Baru
        $barangBaru = $this->barangModel->find($idBarangBaru);
        
        if (!$barangBaru) {
            if ($barangLama) {
                 $this->barangModel->update($idBarangLama, ['jumlah_stok' => $barangLama['jumlah_stok']]);
            }
            session()->setFlashdata('error', 'Barang tujuan tidak ditemukan.');
            return redirect()->to('/laporan');
        }

        // Cek Stok
        $stokTersedia = $barangBaru['jumlah_stok'];

        if ($stokTersedia < $jumlahBaru) {
            $barangLamaRequery = $this->barangModel->find($idBarangLama);
            if($barangLamaRequery) {
                $this->barangModel->update($idBarangLama, ['jumlah_stok' => $barangLamaRequery['jumlah_stok'] - $jumlahLama]);
            }

            session()->setFlashdata('error', "Stok tidak cukup untuk update!");
            return redirect()->to('/laporan');
        }

        // Update Stok Baru
        $new_stok = $stokTersedia - $jumlahBaru;
        $this->barangModel->update($idBarangBaru, ['jumlah_stok' => $new_stok]);

        // Update Data Laporan
        $harga_jual      = (float)$barangBaru['harga_jual'];
        $total_penjualan = $harga_jual * $jumlahBaru;

        $dataUpdate = [
            'id_laporan'      => $id_laporan,
            'id_barang'       => $idBarangBaru,
            'jumlah_terjual'  => $jumlahBaru,
            'harga_satuan'    => $harga_jual,
            'total_penjualan' => $total_penjualan,
        ];

        $this->laporanModel->save($dataUpdate);

        session()->setFlashdata('pesan', 'Transaksi berhasil diperbarui.');
        return redirect()->to('/laporan');
    }

    // DELETE 
    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $laporan = $this->laporanModel->find($id);

        if ($laporan) {
            $id_barang = $laporan['id_barang'];
            $jumlah_terjual = $laporan['jumlah_terjual'];

            $barang = $this->barangModel->find($id_barang);
            if ($barang) {
                $new_stok = $barang['jumlah_stok'] + $jumlah_terjual;
                $this->barangModel->update($id_barang, ['jumlah_stok' => $new_stok]);
            }

            $this->laporanModel->delete($id);
            session()->setFlashdata('pesan', 'Transaksi dibatalkan, stok barang telah dikembalikan.');
        } else {
            session()->setFlashdata('error', 'Data laporan tidak ditemukan.');
        }

        return redirect()->to('/laporan');
    }

    // DOWNLOAD PDF 
    public function downloadPdf()
    {
        date_default_timezone_set('Asia/Jakarta');

        $tglAwal  = $this->request->getPost('tgl_awal');
        $tglAkhir = $this->request->getPost('tgl_akhir');

        $builder = $this->laporanModel
            ->select('laporan.*, barang.nama_barang, barang.kode_barang, barang.harga_beli')
            ->join('barang', 'barang.id_barang = laporan.id_barang', 'left');

        if (!empty($tglAwal) && !empty($tglAkhir)) {
            $builder->where('tanggal_laporan >=', $tglAwal)
                    ->where('tanggal_laporan <=', $tglAkhir);
            $periode = date('d M Y', strtotime($tglAwal)) . ' - ' . date('d M Y', strtotime($tglAkhir));
        } else {
            $periode = 'Semua Data';
        }

        $laporan = $builder->orderBy('tanggal_laporan', 'DESC')->findAll();

        $data = [
            'laporan' => $laporan,
            'periode' => $periode
        ];
       
        $html = view('laporan/pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'Laporan_Penjualan_' . date('Ymd_His') . '.pdf';
        $dompdf->stream($filename, ["Attachment" => false]);
    }
}