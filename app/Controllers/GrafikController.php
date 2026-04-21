<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LaporanModel;
use CodeIgniter\I18n\Time;

class GrafikController extends BaseController
{
    public function index()
    {
        $model = new LaporanModel();
        $now = Time::now();
        $currentYear = $now->getYear();

        
        // DATA MINGGUAN 
        
        $dataWeekly = $model->select("CONCAT('M', FLOOR((DAY(tanggal_laporan) - 1) / 7) + 1, '-', DATE_FORMAT(tanggal_laporan, '%b')) as label_minggu")
                            ->join('barang', 'barang.id_barang = laporan.id_barang', 'left') // JOIN TABEL BARANG
                            ->selectSum('jumlah_terjual', 'qty')
                            ->selectSum('total_penjualan', 'omset')
                            
                            ->select('SUM((laporan.harga_satuan - barang.harga_beli) * laporan.jumlah_terjual) as profit') 
                            ->where('YEAR(tanggal_laporan)', $currentYear)
                            ->groupBy("MONTH(tanggal_laporan), FLOOR((DAY(tanggal_laporan) - 1) / 7)")
                            ->orderBy("tanggal_laporan", 'ASC')
                            ->findAll();

        $chartLabelWeekly  = [];
        $chartQtyWeekly    = [];
        $chartProfitWeekly = [];

        foreach ($dataWeekly as $row) {
            $chartLabelWeekly[]  = $row['label_minggu'];
            $chartQtyWeekly[]    = (int)$row['qty'];
            $chartProfitWeekly[] = (float)$row['profit'];
        }        
        // DATA BULANAN 
        
        $dataMonthly = $model->select("DATE_FORMAT(tanggal_laporan, '%b %Y') as label_bulan")
                             ->join('barang', 'barang.id_barang = laporan.id_barang', 'left') // JOIN TABEL BARANG
                             ->selectSum('jumlah_terjual', 'qty')
                             ->selectSum('total_penjualan', 'omset')
                            
                             ->select('SUM((laporan.harga_satuan - barang.harga_beli) * laporan.jumlah_terjual) as profit')
                             ->groupBy("DATE_FORMAT(tanggal_laporan, '%Y-%m')")
                             ->orderBy("tanggal_laporan", 'ASC')
                             ->findAll();

        $chartLabelMonthly  = [];
        $chartQtyMonthly    = [];
        $chartProfitMonthly = [];
        
        $totalQtyAll    = 0;
        $totalProfitAll = 0;

        foreach ($dataMonthly as $row) {
            $chartLabelMonthly[]  = $row['label_bulan'];
            $chartQtyMonthly[]    = (int)$row['qty'];
            $chartProfitMonthly[] = (float)$row['profit'];
            
            $totalQtyAll    += $row['qty'];
            $totalProfitAll += $row['profit'];
        }

        
        //STATISTIK KARTU & PERFORMA
        $jumlahData = count($dataMonthly) > 0 ? count($dataMonthly) : 1;
        $avgQty      = ceil($totalQtyAll / $jumlahData);
        $avgProfit   = $totalProfitAll / $jumlahData;

        // Fungsi Helper untuk ambil data bulan tertentu
        $getDataByMonth = function($m, $y) use ($model) {
            return $model->selectSum('jumlah_terjual', 'qty')
                         ->join('barang', 'barang.id_barang = laporan.id_barang', 'left') // JOIN TABEL BARANG
                         // RUMUS REAL
                         ->select('SUM((laporan.harga_satuan - barang.harga_beli) * laporan.jumlah_terjual) as profit')
                         ->where('MONTH(tanggal_laporan)', $m)
                         ->where('YEAR(tanggal_laporan)', $y)
                         ->first();
        };

        // Data Bulan Ini & Bulan Lalu
        $lastMonthDate = $now->subMonths(1);

        $statBulanIni  = $getDataByMonth($now->getMonth(), $currentYear);
        $statBulanLalu = $getDataByMonth($lastMonthDate->getMonth(), $lastMonthDate->getYear());

        $qtyIni    = $statBulanIni['qty'] ?? 0;
        $profitIni = $statBulanIni['profit'] ?? 0;
        $qtyLalu   = $statBulanLalu['qty'] ?? 0;
        $profitLalu= $statBulanLalu['profit'] ?? 0;

        $data = [
            'title' => 'Grafik Penjualan',
            
            // Data Statistik 
            'total_penjualan'   => $totalQtyAll,
            'total_keuntungan'  => $totalProfitAll,
            'rata_rata_bulanan' => $avgQty,
            'rata_rata_profit'  => $avgProfit,
            
            // DATA CHART MINGGUAN -> view
            'lbl_mingguan'    => json_encode($chartLabelWeekly),
            'qty_mingguan'    => json_encode($chartQtyWeekly),
            'profit_mingguan' => json_encode($chartProfitWeekly),
            
            // DATA CHART BULANAN -> view
            'lbl_bulanan'    => json_encode($chartLabelMonthly),
            'qty_bulanan'    => json_encode($chartQtyMonthly),
            'profit_bulanan' => json_encode($chartProfitMonthly),
            
            // Info bagian bawah (Trend)
            'bulan_ini_nama'   => $now->format('M Y'),
            'qty_bulan_ini'    => $qtyIni,
            'profit_bulan_ini' => $profitIni,
            'trend_qty'        => $qtyIni - $qtyLalu,
            'trend_profit'     => $profitIni - $profitLalu
        ];

        return view('grafik_penjualan', $data);
    }
}