<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #22c55e; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #15803d; text-transform: uppercase; font-size: 18px; }
        .header p { margin: 5px 0 0; color: #666; font-size: 11px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; }
        th { background-color: #22c55e; color: white; text-align: center; font-weight: bold; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .row-total { background-color: #dcfce7; font-weight: bold; }
        
        .footer { margin-top: 20px; text-align: right; font-size: 10px; color: #888; font-style: italic; }

        /* --- CSS TANDA TANGAN --- */
        .signature-section {
            margin-top: 10px; 
            width: 100%;
            text-align: right; 
            page-break-inside: avoid; 
        }
        .sign-box {
            display: inline-block;
            width: 200px; 
            text-align: center;
        }
        .sign-space {
            height: 30px; 
        }
        .owner-name {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>NA Celluler</h2>
        <p>Laporan Penjualan Barang</p>
        <p>Periode: <?= $periode ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="25%">Nama Barang</th>
                <th width="5%">Qty</th> 
                <th width="15%">Harga Satuan</th>
                <th width="15%">Total</th>
                <th width="15%">Keuntungan</th> 
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $grandTotal = 0;
            $grandProfit = 0;

            if (isset($laporan) && count($laporan) > 0):
                foreach ($laporan as $l):
                    $profit = $l['total_penjualan'] * 0.3; 
                    $grandTotal += $l['total_penjualan'];
                    $grandProfit += $profit;
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($l['tanggal_laporan'])) ?></td>
                    <td><?= esc($l['nama_barang']) ?></td>
                    <td class="text-center"><?= $l['jumlah_terjual'] ?></td>
                    <td class="text-right">Rp<?= number_format($l['harga_satuan'], 0, ',', '.') ?></td>
                    <td class="text-right">Rp<?= number_format($l['total_penjualan'], 0, ',', '.') ?></td>
                    <td class="text-right text-bold" style="color:#166534;">
                        Rp<?= number_format($profit, 0, ',', '.') ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <tr class="row-total">
                <td colspan="5" class="text-right">GRAND TOTAL</td>
                <td class="text-right">Rp<?= number_format($grandTotal, 0, ',', '.') ?></td>
                <td class="text-right">Rp<?= number_format($grandProfit, 0, ',', '.') ?></td>
            </tr>

            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <div class="signature-section">
        <div class="sign-box">
            <p>Simpang Empat <?= date('d F Y') ?><br>Disahkan Oleh</p>
            <div class="sign-space"></div>
            <p class="owner-name">( Aldianto/Nella Muldiana )</p>
        </div>
    </div>

</body>
</html>