<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanModel extends Model
{
    protected $table = 'laporan'; 
    protected $primaryKey   = 'id_laporan'; 

    protected $useAutoIncrement = true;
    protected $returnType   = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields = true;
    protected $allowedFields    = [
        'id_barang', 
        'jumlah_terjual', 
        'harga_satuan', 
        'total_penjualan', 
        'tanggal_laporan'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true; 
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at'; 
    protected $updatedField   = 'updated_at'; 
    protected $deletedField   = 'deleted_at'; 

    // Aturan validasi tetap di Model 
    protected $validationRules  = [
        'id_barang'       => 'required|integer',
        'jumlah_terjual'  => 'required|integer|greater_than[0]',
    ];

    protected $validationMessages = [
        'id_barang' => [
            'required' => 'Nama barang wajib dipilih.'
        ],
        'jumlah_terjual' => [
            'required'          => 'Jumlah terjual wajib diisi.',
            'integer'           => 'Jumlah terjual harus berupa angka bulat.',
            'greater_than'      => 'Jumlah terjual harus lebih dari 0.'
        ]
    ];
}