<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang'; // Nama tabel di database
    protected $primaryKey = 'idbarang'; // Primary key
    public $timestamps = false; // Tidak pakai created_at/updated_at
    
    protected $fillable = [
        'jenis',
        'nama',
        'idsatuan',
        'status',
        'harga'
    ];
}
