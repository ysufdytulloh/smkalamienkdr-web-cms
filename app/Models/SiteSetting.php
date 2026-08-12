<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Nama kepala sekolah versi tanda tangan cetak: kapital semua KECUALI
     * gelar akademik di depan (Drs./Dra./Ir./Dr.), yang tetap apa adanya.
     * Diminta user supaya "Drs. H. Achmad Kirom" tampil "Drs. H. ACHMAD KIROM"
     * di blok TTD, dipakai di surat-diterima, pengumuman-kelulusan, dan
     * dokumen cetak lain yang butuh nama kepala sekolah buat tanda tangan.
     */
    public static function kepalaSekolahTtd(string $default = '(........................................)'): string
    {
        $nama = static::get('kepala_sekolah_nama');

        if (! $nama) {
            return $default;
        }

        if (preg_match('/^((?:Drs|Dra|Ir|Dr)\.)\s*/i', $nama, $match)) {
            return $match[1].' '.strtoupper(trim(substr($nama, strlen($match[0]))));
        }

        return strtoupper($nama);
    }
}
