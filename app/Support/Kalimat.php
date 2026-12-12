<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use JsonSerializable;
use Stringable;

final class Kalimat implements JsonSerializable, Stringable
{
    private function __construct(
        private readonly string $kunci,
        private readonly array $isi = [],
        private readonly ?array $bagian = null,
        private readonly string $pemisah = ', ',
        private readonly ?string $tanggal = null,
    ) {}

    public static function buat(string $kunci, array $isi = []): self
    {
        return new self($kunci, $isi);
    }

    public static function gabung(array $bagian, string $pemisah = ', '): self
    {
        return new self('', [], array_values(array_filter($bagian, fn ($b) => $b !== null && $b !== '')), $pemisah);
    }

    public static function tanggal(CarbonInterface $waktu, string $format): self
    {
        return new self($format, [], null, ', ', $waktu->toIso8601String());
    }

    public static function dari(array $data): self
    {
        if (isset($data['t'])) {
            return self::tanggal(Carbon::parse($data['t']), (string) ($data['f'] ?? 'j M Y'));
        }

        if (isset($data['g'])) {
            return self::gabung(array_map(fn ($b) => is_array($b) ? self::dari($b) : $b, $data['g']), $data['s'] ?? ', ');
        }

        return self::buat((string) ($data['k'] ?? ''), array_map(fn ($v) => is_array($v) ? self::dari($v) : $v, $data['p'] ?? []));
    }

    public static function teksDari(string|self|null $nilai, ?string $bahasa = null): ?string
    {
        return $nilai instanceof self ? $nilai->teks($bahasa) : $nilai;
    }

    public function teks(?string $bahasa = null): string
    {
        if ($this->tanggal !== null) {
            return Carbon::parse($this->tanggal)->locale($bahasa ?? app()->getLocale())->translatedFormat($this->kunci);
        }

        if ($this->bagian !== null) {
            return implode($this->pemisah, array_map(fn ($b) => $b instanceof self ? $b->teks($bahasa) : (string) $b, $this->bagian));
        }

        $isi = array_map(fn ($v) => $v instanceof self ? $v->teks($bahasa) : (string) $v, $this->isi);

        return __($this->kunci, $isi, $bahasa);
    }

    public function simpan(): array
    {
        if ($this->tanggal !== null) {
            return ['t' => $this->tanggal, 'f' => $this->kunci];
        }

        if ($this->bagian !== null) {
            return ['g' => array_map(fn ($b) => $b instanceof self ? $b->simpan() : (string) $b, $this->bagian), 's' => $this->pemisah];
        }

        return ['k' => $this->kunci, 'p' => array_map(fn ($v) => $v instanceof self ? $v->simpan() : $v, $this->isi)];
    }

    public function jsonSerialize(): array
    {
        return $this->simpan();
    }

    public function __toString(): string
    {
        return $this->teks();
    }
}
