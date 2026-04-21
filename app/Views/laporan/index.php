<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="min-h-screen w-full bg-[#BAF3D8] px-4 py-8 font-sans">

    <!-- HEADER -->
    <div class="bg-white p-6 rounded-xl shadow-sm mb-6 border border-gray-100 flex flex-col md:flex-row justify-between items-center">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                Laporan Penjualan
            </h2>
            <p class="text-sm text-gray-500 mt-1">Data Transaksi NA Celluler</p>
        </div>
        
        <div class="flex items-center gap-3 mt-4 md:mt-0">
            <!-- Tombol Download PDF -->
            <button onclick="openModal('modalPdf')" 
               class="px-5 py-2.5 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 transition duration-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Download Laporan
            </button>

            <!-- Tombol Tambah (Hanya Admin) -->
            <?php if (session()->get('role') === 'admin'): ?>
            <button onclick="openModal('modalAdd')" 
            class="px-5 py-2.5 bg-green-800 text-white font-semibold rounded-lg shadow-md hover:bg-green-900 transition duration-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Catat Transaksi
            </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <span class="font-bold">Berhasil!</span> <?= session()->getFlashdata('pesan') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error') || session()->getFlashdata('errors')): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <span class="font-bold">Terjadi Kesalahan:</span>
            <span class="block"><?= session()->getFlashdata('error') ?></span>
             <?php if(session()->getFlashdata('errors')): ?>
                <ul class="list-disc list-inside text-sm mt-1">
                    <?php foreach (session()->getFlashdata('errors') as $err) : ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- TABEL -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Barang</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">jumlah</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Harga Satuan</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Keuntungan (Bersih)</th>
                        
                        <?php if (session()->get('role') === 'admin'): ?>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (isset($laporan) && count($laporan) > 0): ?>
                        <?php foreach ($laporan as $l): ?>
                            <?php 
                                $harga_beli = $l['harga_beli'] ?? 0;
                                $profit = ($l['harga_satuan'] - $harga_beli) * $l['jumlah_terjual'];
                            ?>

                            <tr class="hover:bg-gray-50 transition duration-150">
                                <!-- TANGGAL -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                    <?php
                                        $tgl = $l['tanggal_laporan'] ?? null;
                                        echo (!empty($tgl) && strtotime($tgl)) 
                                            ? date('d M Y', strtotime($tgl)) 
                                            : '-';
                                    ?>
                                </td>

                                <!-- NAMA BARANG -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?= esc($l['nama_barang']) ?></div>
                                    <div class="text-xs text-gray-500"><?= esc($l['kode_barang']) ?></div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-700">
                                    <?= esc($l['jumlah_terjual']) ?>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">
                                    Rp<?= number_format($l['harga_satuan'], 0, ',', '.') ?>
                                </td>
                                
                                <!-- TOTAL -->
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">
                                    Rp<?= number_format($l['total_penjualan'], 0, ',', '.') ?>
                                </td>

                                <!-- KEUNTUNGAN -->
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-green-600">
                                    Rp<?= number_format($profit, 0, ',', '.') ?>
                                </td>
                                
                                <!-- AKSI -->
                                <?php if (session()->get('role') === 'admin'): ?>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <button type="button" 
                                            onclick='openEditModal(<?= json_encode($l) ?>)'
                                            class="text-blue-600 hover:text-blue-900 mr-3 font-semibold">
                                        Edit
                                    </button>
                                    <button type="button" 
                                            onclick="openDeleteModal(<?= esc($l['id_laporan']) ?>, '<?= esc($l['nama_barang']) ?>')"
                                            class="text-red-600 hover:text-red-900 font-semibold">
                                        Batal
                                    </button>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= (session()->get('role') === 'admin') ? 7 : 6 ?>" class="px-6 py-8 text-center text-gray-500">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL SECTION -->

<!-- MODAL DOWNLOAD PDF -->
<div id="modalPdf" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeModal('modalPdf')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full">
            <div class="bg-green-600 px-4 py-3 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-white flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Download Laporan PDF
                </h3>
            </div>
            <form action="/laporan/downloadPdf" method="post" target="_blank">
                <?= csrf_field() ?>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                    <div class="space-y-4">
                        <p class="text-sm text-gray-500">Pilih rentang tanggal laporan. Kosongkan jika ingin semua data.</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                                <input type="date" name="tgl_awal" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                                <input type="date" name="tgl_akhir" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" onclick="closeModal('modalPdf')" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 sm:ml-3 sm:w-auto sm:text-sm">Download Sekarang</button>
                    <button type="button" onclick="closeModal('modalPdf')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if (session()->get('role') === 'admin'): ?>
    <!-- MODAL TAMBAH -->
    <div id="modalAdd" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeModal('modalAdd')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <div class="bg-green-600 px-4 py-3 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-white">Catat Transaksi Baru</h3>
                </div>
                <form action="/laporan/store" method="post" id="formAdd">
                    <?= csrf_field() ?>
                    <input type="hidden" name="tanggal_laporan" value="<?= date('Y-m-d') ?>">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                                <input type="text" value="<?= date('d F Y') ?>" disabled class="mt-1 block w-full bg-gray-100 border border-gray-300 rounded-md shadow-sm p-2 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pilih Barang <span class="text-red-500">*</span></label>
                                <select name="id_barang" id="add_id_barang" required onchange="calcAdd()" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                                    <option value="" data-price="0" data-stok="0">-- Pilih Barang --</option>
                                    <?php foreach($barang_list as $b): ?>
                                        <option value="<?= $b['id_barang'] ?>" data-price="<?= $b['harga_jual'] ?>" data-stok="<?= $b['jumlah_stok'] ?>">
                                            <?= $b['kode_barang'] ?> - <?= $b['nama_barang'] ?> (Stok: <?= $b['jumlah_stok'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="mt-1 text-xs text-gray-500" id="add_stok_info">Stok tersedia: -</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jumlah Jual <span class="text-red-500">*</span></label>
                                <input type="number" name="jumlah_terjual" id="add_jumlah" min="1" value="1" required oninput="calcAdd()" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <div class="flex justify-between text-sm mb-1">
                                    <span>Harga Satuan:</span>
                                    <span class="font-semibold" id="add_harga">Rp0</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold text-green-700 border-t border-gray-300 pt-2">
                                    <span>Total:</span>
                                    <span id="add_total">Rp0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                        <button type="button" onclick="closeModal('modalAdd')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div id="modalEdit" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeModal('modalEdit')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <div class="bg-green-600 px-4 py-3 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-white">Edit Transaksi</h3>
                </div>
                <form method="post" id="formEdit">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_laporan" id="edit_id_laporan">
                    <input type="hidden" name="tanggal_laporan" id="edit_tanggal_hidden">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                        <div class="space-y-4">
                            <div class="bg-yellow-50 p-3 rounded border border-yellow-200 text-xs text-yellow-800 mb-2">
                                <strong>Perhatian:</strong> Mengubah jumlah jual akan otomatis mempengaruhi stok barang saat ini.
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Barang <span class="text-red-500">*</span></label>
                                <select name="id_barang" id="edit_id_barang" required onchange="calcEdit()" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                                    <?php foreach($barang_list as $b): ?>
                                        <option value="<?= $b['id_barang'] ?>" data-price="<?= $b['harga_jual'] ?>" data-stok="<?= $b['jumlah_stok'] ?>">
                                            <?= $b['kode_barang'] ?> - <?= $b['nama_barang'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jumlah Jual</label>
                                <input type="number" name="jumlah_terjual" id="edit_jumlah" min="1" required oninput="calcEdit()" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <div class="flex justify-between text-sm mb-1">
                                    <span>Harga Satuan:</span>
                                    <span class="font-semibold" id="edit_harga">Rp0</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold text-green-700 border-t border-gray-300 pt-2">
                                    <span>Total Baru:</span>
                                    <span id="edit_total">Rp0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 sm:ml-3 sm:w-auto sm:text-sm">Update</button>
                        <button type="button" onclick="closeModal('modalEdit')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL DELETE -->
    <div id="modalDelete" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeModal('modalDelete')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Batalkan Transaksi?</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Anda yakin ingin membatalkan penjualan <span id="deleteItemName" class="font-bold text-gray-800"></span>? <br><br> <span class="text-green-600 font-bold">Stok barang akan dikembalikan otomatis.</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <a id="btnConfirmDelete" href="#" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm">Ya, Batalkan</a>
                    <button type="button" onclick="closeModal('modalDelete')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Kembali</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

<!-- JAVASCRIPT LOGIC -->
<?= $this->section('scripts') ?>
<script>
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
    }
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    <?php if (session()->get('role') === 'admin'): ?>
    
    function calcAdd() {
        const select = document.getElementById('add_id_barang');
        const option = select.options[select.selectedIndex];
        const qty = document.getElementById('add_jumlah').value || 0;
        const price = option.getAttribute('data-price') || 0;
        const stock = option.getAttribute('data-stok') || 0;

        document.getElementById('add_stok_info').innerText = `Stok tersedia: ${stock} unit`;
        document.getElementById('add_harga').innerText = formatRupiah(price);
        document.getElementById('add_total').innerText = formatRupiah(price * qty);

        const inputQty = document.getElementById('add_jumlah');
        if(parseInt(qty) > parseInt(stock)) {
            inputQty.classList.add('border-red-500');
            document.getElementById('add_stok_info').classList.add('text-red-600');
            document.getElementById('add_stok_info').innerText = `Stok Tidak Cukup! (Tersedia: ${stock})`;
        } else {
            inputQty.classList.remove('border-red-500');
            document.getElementById('add_stok_info').classList.remove('text-red-600');
        }
    }

    function openEditModal(data) {
        document.getElementById('formEdit').action = '/laporan/update/' + data.id_laporan;
        document.getElementById('edit_id_laporan').value = data.id_laporan;
        document.getElementById('edit_tanggal_hidden').value = data.tanggal_laporan;
        document.getElementById('edit_id_barang').value = data.id_barang;
        document.getElementById('edit_jumlah').value = data.jumlah_terjual;
        calcEdit();
        openModal('modalEdit');
    }

    function calcEdit() {
        const select = document.getElementById('edit_id_barang');
        const option = select.options[select.selectedIndex];
        const qty = document.getElementById('edit_jumlah').value || 0;
        const price = option.getAttribute('data-price') || 0;
        document.getElementById('edit_harga').innerText = formatRupiah(price);
        document.getElementById('edit_total').innerText = formatRupiah(price * qty);
    }

    function openDeleteModal(id, name) {
        document.getElementById('deleteItemName').innerText = name;
        document.getElementById('btnConfirmDelete').href = '/laporan/delete/' + id;
        openModal('modalDelete');
    }

    <?php endif; ?>
    
    document.addEventListener('keydown', function(e) {
        if(e.key === "Escape") {
            closeModal('modalPdf'); 
            closeModal('modalAdd');
            closeModal('modalEdit');
            closeModal('modalDelete');
        }
    });
</script>
<?= $this->endSection() ?>