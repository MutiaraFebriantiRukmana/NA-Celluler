<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\LaporanModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $laporanModel = new LaporanModel();
       
        //TOTAL PRODUK
        $totalProduk = $barangModel->countAllResults();
     
        // TOTAL STOK SELURUH BARANG
        $queryStok = $barangModel->selectSum('jumlah_stok')->first(); 
        $totalStok = $queryStok['jumlah_stok'] ?? 0;

        // PENJUALAN HARI INI (OMSET)
        $today = date('Y-m-d');
        $queryJualHariIni = $laporanModel->selectSum('total_penjualan')
                                         ->where('DATE(tanggal_laporan)', $today)
                                         ->first();
        $penjualanHariIni = $queryJualHariIni['total_penjualan'] ?? 0;

        // KEUNTUNGAN BULAN INI 
        $bulanIni = date('m');
        $tahunIni = date('Y');
        $queryProfit = $laporanModel
            ->select('SUM((laporan.harga_satuan - barang.harga_beli) * laporan.jumlah_terjual) as profit')
            ->join('barang', 'barang.id_barang = laporan.id_barang', 'left') // Wajib Join
            ->where('MONTH(tanggal_laporan)', $bulanIni)
            ->where('YEAR(tanggal_laporan)', $tahunIni)
            ->first();

        $keuntunganBulanIni = $queryProfit['profit'] ?? 0; 

        // STOK MENIPIS
        $stokMenipis = $barangModel->where('jumlah_stok <=', 10) 
                                   ->orderBy('jumlah_stok', 'ASC') 
                                   ->findAll(20); 

    
        //PENJUALAN TERBARU
        $penjualanTerbaru = $laporanModel->select('laporan.*, barang.nama_barang')
                                         ->join('barang', 'barang.id_barang = laporan.id_barang', 'left')
                                         ->orderBy('laporan.tanggal_laporan', 'DESC')
                                         ->orderBy('laporan.created_at', 'DESC') 
                                         ->findAll(5);
        // Memasukkan data ke view
        $data = [
            'title'              => 'Dashboard | NA Celluler',
            'role'               => session()->get('role'),
            'card_total_produk'  => $totalProduk,
            'card_total_stok'    => $totalStok,
            'card_jual_harian'   => $penjualanHariIni,
            'card_untung_bulan'  => $keuntunganBulanIni, 
            'stok_menipis'       => $stokMenipis,
            'penjualan_terbaru'  => $penjualanTerbaru
        ];

        $viewName = (session()->get('role') === 'admin') ? 'dashboard_admin' : 'dashboard_owner';
        return view($viewName, $data);
    }
}