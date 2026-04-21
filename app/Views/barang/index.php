<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="min-h-screen w-full bg-[#BAF3D8] px-4 py-8 font-sans">

    <!--HEADER -->
    <div class="bg-white p-6 rounded-xl shadow-sm mb-6 border border-gray-100 flex flex-col md:flex-row justify-between items-center">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                Daftar Stok Barang
            </h2>
            <p class="text-sm text-gray-500 mt-1">Kelola Stok Barang Na Celluler</p>
        </div>
        
        <div class="flex flex-wrap gap-2 mt-4 md:mt-0">
            <!-- FITUR DOWNLOAD (BARU) -->
            <a href="<?= base_url('barang/export') ?>" 
               class="px-5 py-2.5 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 transition duration-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Download Excel
            </a>

            <!-- pembatasan role-->
            <?php if (session()->get('role') === 'admin'): ?>
            <button onclick="openModal('modalAdd')" 
               class="px-5 py-2.5 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 transition duration-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Barang Baru
            </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- NOTIFIKASI / FLASHDATA -->
    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <span class="font-bold">Berhasil!</span> <?= session()->getFlashdata('pesan') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <p class="font-bold">Gagal Menyimpan:</p>
            <ul class="list-disc list-inside text-sm">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Tabel-->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No.</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Barang</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">H. Beli</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">H. Jual</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Stok</th>
                        
                        <?php if (session()->get('role') === 'admin'): ?>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $i = 1; ?>
                    <?php if (isset($barang) && is_array($barang) && count($barang) > 0): ?>
                        <?php foreach ($barang as $b): ?>
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $i++ ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900"><?= esc($b['kode_barang']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= esc($b['nama_barang']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">Rp<?= number_format(esc($b['harga_beli']), 0, ',', '.') ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">Rp<?= number_format(esc($b['harga_jual']), 0, ',', '.') ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?= esc($b['jumlah_stok']) <= 5 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' ?>">
                                        <?= esc($b['jumlah_stok']) ?>
                                    </span>
                                </td>
                                
                                <?php if (session()->get('role') === 'admin'): ?>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                    <div class="flex justify-center space-x-3">
                                        <button type="button" 
                                            onclick='openEditModal(<?= json_encode($b) ?>)'
                                            class="text-green-600 hover:text-green-900 transition duration-150 font-semibold">
                                            Edit
                                        </button>
                                        <button type="button" 
                                           onclick="openDeleteModal(<?= esc($b['id_barang']) ?>, '<?= esc($b['nama_barang']) ?>')"
                                           class="text-red-600 hover:text-red-900 transition duration-150 font-semibold">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= (session()->get('role') === 'admin') ? 7 : 6 ?>" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data barang.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- MODAL -> pembatasan role khusus admin-->

<?php if (session()->get('role') === 'admin'): ?>

<!-- TAMBAH BARANG -->
<div id="modalAdd" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeModal('modalAdd')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-green-600 px-4 py-3 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-white">Tambah Barang Baru</h3>
            </div>
            <form action="/barang/store" method="post">
                <?= csrf_field() ?>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                    <div class="grid gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kode Barang</label>
                            <input type="text" name="kode_barang" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                            <input type="text" name="nama_barang" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Harga Beli</label>
                                <input type="number" name="harga_beli" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Harga Jual</label>
                                <input type="number" name="harga_jual" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Stok Awal</label>
                            <input type="number" name="jumlah_stok" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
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

<!-- EDIT BARANG  -->
<div id="modalEdit" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeModal('modalEdit')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-green-600 px-4 py-3 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-white">Edit Data Barang</h3>
            </div>
            <form id="formEdit" method="post">
                <?= csrf_field() ?>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                    <div class="grid gap-4">
                        <input type="hidden" id="edit_id_barang" name="id_barang">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kode Barang</label>
                            <input type="text" id="edit_kode" name="kode_barang" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                            <input type="text" id="edit_nama" name="nama_barang" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Harga Beli</label>
                                <input type="number" id="edit_beli" name="harga_beli" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Harga Jual</label>
                                <input type="number" id="edit_jual" name="harga_jual" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Stok</label>
                            <input type="number" id="edit_stok" name="jumlah_stok" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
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

<!-- HAPUS BARANG -->
<div id="modalDelete" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeModal('modalDelete')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Konfirmasi Penghapusan</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus <span id="deleteItemName" class="font-bold text-gray-800"></span>? Data yang dihapus tidak dapat dikembalikan.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <a id="btnConfirmDelete" href="#" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm">Ya, Hapus</a>
                <button type="button" onclick="closeModal('modalDelete')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<!-- JAVASCRIPT -->
<?= $this->section('scripts') ?>
<script>
    // Fungsi Buka Modal Generik
    function openModal(modalID) {
        const modal = document.getElementById(modalID);
        if(modal) modal.classList.remove('hidden');
    }

    // Fungsi Tutup Modal Generik
    function closeModal(modalID) {
        const modal = document.getElementById(modalID);
        if(modal) modal.classList.add('hidden');
    }

    // Hanya definisikan fungsi ini jika itu Admin
    <?php if (session()->get('role') === 'admin'): ?>

    function openEditModal(data) {
        const form = document.getElementById('formEdit');
        if(!form) return;

        form.action = '/barang/update/' + data.id_barang;

        document.getElementById('edit_id_barang').value = data.id_barang;
        document.getElementById('edit_kode').value = data.kode_barang;
        document.getElementById('edit_nama').value = data.nama_barang;
        document.getElementById('edit_beli').value = data.harga_beli;
        document.getElementById('edit_jual').value = data.harga_jual;
        document.getElementById('edit_stok').value = data.jumlah_stok;

        openModal('modalEdit');
    }

    function openDeleteModal(id, name) {
        document.getElementById('deleteItemName').innerText = name;
        document.getElementById('btnConfirmDelete').href = '/barang/delete/' + id;
        openModal('modalDelete');
    }

    <?php endif; ?>

    // menutup modal dengan esc
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") {
            closeModal('modalAdd');
            closeModal('modalEdit');
            closeModal('modalDelete');
        }
    });
</script>
<?= $this->endSection() ?>