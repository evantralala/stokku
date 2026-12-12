<?php

namespace App\Models;

use App\Support\Kalimat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/** Pemberitahuan untuk satu pengguna. Dibuat lewat App\Services\NotifikasiService. */
class Notifikasi extends Model
{
    use SoftDeletes;

    public const MAKS_JUDUL = 100;
    public const MAKS_KETERANGAN = 255;

    protected $table = 'notifikasi';

    protected $fillable = [
        'user_id',
        'judul',
        'keterangan',
        'tautan',
        'terjemahan',
        'dibaca_pada',
    ];

    protected function casts(): array
    {
        return [
            'dibaca_pada' => 'datetime',
            'terjemahan'  => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeMilik(Builder $query, int $userId): void
    {
        $query->where('user_id', $userId);
    }

    public function scopeBelumDibaca(Builder $query): void
    {
        $query->whereNull('dibaca_pada');
    }

    public function judulTampil(): string
    {
        $data = $this->terjemahan['judul'] ?? null;

        return $data ? Str::limit(Kalimat::dari($data)->teks(), self::MAKS_JUDUL, '') : $this->judul;
    }

    public function keteranganTampil(): ?string
    {
        $data = $this->terjemahan['keterangan'] ?? null;

        return $data ? Str::limit(Kalimat::dari($data)->teks(), self::MAKS_KETERANGAN - 3) : $this->keterangan;
    }

    public function sudahDibaca(): bool
    {
        return $this->dibaca_pada !== null;
    }

    public function tandaiDibaca(): void
    {
        if ($this->dibaca_pada === null) {
            $this->update(['dibaca_pada' => now()]);
        }
    }
}
