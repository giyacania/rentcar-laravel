<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mobil extends Model
{
    protected $table = 'mobil';

    protected $primaryKey = 'mobil_id';

    public $timestamps = false;

    protected $fillable = [
        'plat_nomor',
        'merk',
        'model',
        'tahun',
        'harga_sewa',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'harga_sewa' => 'integer',
        ];
    }

    public function transaksiSewa(): HasMany
    {
        return $this->hasMany(TransaksiSewa::class, 'mobil_id', 'mobil_id');
    }
}
