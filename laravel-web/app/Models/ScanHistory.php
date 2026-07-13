<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScanHistory extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI: Mengizinkan kolom-kolom ini diisi data
    protected $fillable = [
        'image_path',
        'disease_id',
        'confidence_score',
    ];

    // Relasi balik ke model Disease agar bisa membaca detail penyakitnya
    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }
}