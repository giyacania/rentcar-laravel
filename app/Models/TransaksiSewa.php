<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiSewa extends Model
{
    protected $table = 'transaksi_sewa';

    protected $primaryKey = 'sewa_id';

    public $timestamps = false;

    protected $fillable = [
        'pelanggan_id',
        'mobil_id',
        'petugas_id',
        'tgl_sewa',
        'tgl_kembali',
        'lama_sewa',
        'total_bayar',
    ];

    protected function casts(): array
    {
        return [
            'tgl_sewa' => 'date',
            'tgl_kembali' => 'date',
            'lama_sewa' => 'integer',
            'total_bayar' => 'integer',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'pelanggan_id');
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class, 'mobil_id', 'mobil_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'petugas_id', 'petugas_id');
    }
}
