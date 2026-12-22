<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $primaryKey = 'pelanggan_id';

    public $timestamps = false;

    protected $fillable = [
        'nama_pelanggan',
        'nik',
        'no_hp',
        'alamat',
    ];

    public function transaksiSewa(): HasMany
    {
        return $this->hasMany(TransaksiSewa::class, 'pelanggan_id', 'pelanggan_id');
    }
}
