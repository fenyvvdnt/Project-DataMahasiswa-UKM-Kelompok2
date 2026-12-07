<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ukm extends Model
{
    protected $table = 'ukm';

    protected $fillable = [
        'nama_ukm',
        'kategori',
        'jenis',
        'deskripsi',
        'pembina',
        'kuota',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public function pendaftaranUkm(): HasMany
    {
        return $this->hasMany(PendaftaranUkm::class, 'ukm_id', 'id');
    }
}