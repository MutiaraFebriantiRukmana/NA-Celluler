<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table             = 'barang'; 
    protected $primaryKey        = 'id_barang'; 
    protected $useAutoIncrement  = true;
    protected $returnType        = 'array'; 
    protected $useSoftDeletes    = true;  
    
    protected $allowedFields     = [
        'kode_barang', 
        'nama_barang', 
        'harga_beli', 
        'harga_jual', 
        'jumlah_stok',
        'created_at', 
        'updated_at',
        'deleted_at',
    ];
 
    protected $useTimestamps     = true;
    protected $dateFormat        = 'datetime';
    protected $createdField      = 'created_at';
    protected $updatedField      = 'updated_at';
    protected $deletedField      = 'deleted_at';

    // Konfigurasi Validasi
    protected $validationRules     = [
        'id_barang'   => 'permit_empty',
        'kode_barang' => 'required|is_unique[barang.kode_barang,id_barang,{id_barang}]|max_length[100]',
        'nama_barang' => 'required|max_length[255]',
        'harga_beli'  => 'required|numeric',
        'harga_jual'  => 'required|numeric',
        'jumlah_stok' => 'required|integer|greater_than_equal_to[0]',
    ];
    
    protected $validationMessages = [
        'kode_barang' => [
            'required'   => 'Kode barang wajib diisi.',
            'is_unique'  => 'Kode barang sudah terdaftar.'
        ],
        'nama_barang' => [
            'required' => 'Nama barang wajib diisi.'
        ],
        'jumlah_stok' => [
            'required'              => 'Jumlah stok wajib diisi.',
            'integer'               => 'Jumlah stok harus berupa angka bulat.',
            'greater_than_equal_to' => 'Jumlah stok tidak boleh negatif.'
        ]
    ];
    
    protected $skipValidation      = false;
    protected $cleanValidationRules = true;
    
}