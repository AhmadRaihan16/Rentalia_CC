<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Mobil extends Model
{
    use HasFactory,SoftDeletes;

    protected $table='mobils';
    protected $ID='id';
    protected $fillable=['id', 'user_id', 'Plat_nomor', 'Merk', 'Jenis', 'Kapasitas', 'Harga', 'Foto', 'Status'];

    public static function fotoUrl(?string $foto): string
    {
        if (! $foto) {
            return '';
        }

        $disk = config('filesystems.mobil_disk', 'public');

        return $disk === 'public'
            ? asset('storage/mobil/' . $foto)
            : Storage::disk($disk)->url('mobil/' . $foto);
    }

    public function getFotoUrlAttribute(): string
    {
        return self::fotoUrl($this->Foto);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}