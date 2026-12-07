<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranUkm extends Model
{
    protected $table = 'pendaftaran_ukm';

    protected $fillable = [
        'npm',
        'ukm_id',
        'periode',
        'alasan',
        'jabatan',
        'status',
        'tanggal_daftar',
        'tanggal_diputuskan',
        'nomor_surat',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'npm', 'npm');
    }

    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class, 'ukm_id', 'id');
    }
}