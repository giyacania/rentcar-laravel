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

    public function getImageUrlAttribute(): string
    {
        return self::resolveImageUrl($this->merk, $this->model, $this->mobil_id);
    }

    public static function resolveImageUrl(?string $merk, ?string $model, ?int $mobilId = 1): string
    {
        $name = strtolower(trim(($merk ?? '').' '.($model ?? '')));

        if (preg_match('/brio|jazz|agya|ayla|yaris|city|swift|ignis|civic|hatchback/', $name)) {
            $path = 'images/cars/brio.jpg';
        } elseif (preg_match('/xpander|livina|stargazer|innova|zenix|alphard/', $name)) {
            $path = 'images/cars/xpander.jpg';
        } elseif (preg_match('/terios|rush|fortuner|pajero|crv|cr-v|hrv|hr-v|brv|br-v|raize|rocky/', $name)) {
            $path = 'images/cars/terios.jpg';
        } elseif (preg_match('/avanza|xenia|ertiga|mobilio|calya|sigra|veloz/', $name)) {
            $path = 'images/cars/avanza.jpg';
        } else {
            $pool = [
                'images/cars/avanza.jpg',
                'images/cars/brio.jpg',
                'images/cars/xpander.jpg',
                'images/cars/terios.jpg',
            ];
            $path = $pool[abs(((int) ($mobilId ?? 1)) - 1) % count($pool)];
        }

        return asset($path);
    }

    public function getCategoryLabelAttribute(): string
    {
        $name = strtolower(trim(($this->merk ?? '').' '.($this->model ?? '')));

        if (preg_match('/brio|jazz|agya|ayla|yaris|city|swift|ignis|civic|hatchback/', $name)) {
            return 'City Car';
        }
        if (preg_match('/terios|rush|fortuner|pajero|crv|cr-v|hrv|hr-v|brv|br-v|raize|rocky/', $name)) {
            return 'SUV';
        }
        if (preg_match('/avanza|xenia|ertiga|mobilio|calya|sigra|veloz|xpander|livina|stargazer|innova|zenix|alphard/', $name)) {
            return 'MPV';
        }

        return 'Mobil';
    }

    public function getSeatsLabelAttribute(): string
    {
        return in_array($this->category_label, ['MPV', 'SUV'], true) ? '7 Kursi' : '5 Kursi';
    }
}
