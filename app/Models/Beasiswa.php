<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    use HasFactory;
    
    // Nama tabel secara default adalah 'beasiswas'

    protected $fillable = [
        'nama',
        'email',
        'nomor_hp',
        'semester',
        'ipk',
        'pilihan_beasiswa',
        'berkas_syarat',
        'status_ajuan'
    ];

    protected $casts = [
        'ipk' => 'decimal:2',
        'semester' => 'integer'
    ];
}