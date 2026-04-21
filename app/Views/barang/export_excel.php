<!DOCTYPE html>
<html>
<head>
    <style>
        .title {
            text-align: center;
            font-family: sans-serif;
            color: #16a34a; /* Warna Hijau */
            margin-bottom: 0;
        }
        .subtitle {
            text-align: center;
            font-family: sans-serif;
            font-size: 14px;
            margin-top: 5px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-family: sans-serif;
        }
        th {
            background-color: #16a34a; /* Header Hijau */
            color: white;
            padding: 10px;
            border: 1px solid #ddd;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            float: right;
            text-align: center;
            font-family: sans-serif;
        }
        .space {
            height: 70px;
        }
    </style>
</head>
<body>

    <h1 class="title">NA CELLULER</h1>
    <div class="subtitle">
        Laporan Stok Barang<br>
        Tanggal Cetak: <?= $tgl ?>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($barang as $b): ?>
            <tr>
                <td class="text-center"><?= $i++ ?></td>
                <td><?= $b['kode_barang'] ?></td>
                <td><?= $b['nama_barang'] ?></td>
                <td class="text-right">Rp<?= number_format($b['harga_beli'], 0, ',', '.') ?></td>
                <td class="text-right">Rp<?= number_format($b['harga_jual'], 0, ',', '.') ?></td>
                <td class="text-center"><?= $b['jumlah_stok'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Simpang Empat, <?= $tgl ?></p>
        <p>Disahkan Oleh,</p>
        <div class="space"></div>
        <p><b>(Aldianto/Nella Muldiana)</b></p>
    </div>

</body>
</html>