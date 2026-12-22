<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Petugas extends Model
{
    protected $table = 'petugas';

    protected $primaryKey = 'petugas_id';

    public $timestamps = false;

    protected $fillable = [
        'nama_petugas',
        'jabatan',
        'no_hp',
    ];

    public function transaksiSewa(): HasMany
    {
        return $this->hasMany(TransaksiSewa::class, 'petugas_id', 'petugas_id');
    }
}
