<?php

namespace App\Models;

use App\Exceptions\TahunAjaranTerkunciException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Registrant extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Penjagaan kunci tahun dipasang di sini, bukan di tampilan Filament, supaya aksi
     * massal pada tabel, tinker, seeder, atau fitur yang ditambahkan kemudian tidak
     * bisa menembusnya. Tidak menjaga `creating`: membuat pendaftar baru untuk tahun
     * terkunci sengaja tetap dicegah lewat pemeriksaan terpisah di SpmbController,
     * bukan di sini, karena controller butuh menampilkan pesan sebelum berkas diunggah.
     */
    protected static function booted(): void
    {
        static::updating(function (Registrant $model) {
            if ($model->academicYear?->terkunci()) {
                throw new TahunAjaranTerkunciException($model->academicYear);
            }
        });

        static::deleting(function (Registrant $model) {
            if ($model->academicYear?->terkunci()) {
                throw new TahunAjaranTerkunciException($model->academicYear);
            }
        });
    }

    protected $fillable = [
        'academic_year_id', 'program_id', 'registration_wave_id', 'registration_code',
        'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
        'nik', 'no_kk', 'alamat', 'anak_ke', 'no_akta',
        'asal_sekolah', 'tahun_lulus', 'nisn', 'no_hp', 'email', 'prestasi',
        'nama_ibu', 'nik_ibu', 'pendidikan_ibu', 'pekerjaan_ibu',
        'nama_ayah', 'nik_ayah', 'pendidikan_ayah', 'pekerjaan_ayah',
        'no_hp_ortu', 'penghasilan_ortu', 'alamat_ortu',
        'status', 'nilai_seleksi', 'peringkat', 'catatan_admin', 'alasan_ditolak',
        'verified_at', 'accepted_at', 'rejected_at',
        'wa_sent_at', 'email_sent_at', 'submitted_at',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'verified_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
        'wa_sent_at' => 'datetime',
        'email_sent_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    // ── Auto Kapital ───────────────────────────────────────────
    protected function namaLengkap(): Attribute
    {
        return Attribute::set(fn ($v) => Str::upper(trim($v)));
    }

    protected function namaIbu(): Attribute
    {
        return Attribute::set(fn ($v) => Str::upper(trim($v)));
    }

    protected function namaAyah(): Attribute
    {
        return Attribute::set(fn ($v) => Str::upper(trim($v)));
    }

    protected function asalSekolah(): Attribute
    {
        return Attribute::set(fn ($v) => Str::upper(trim($v)));
    }

    protected function tempatLahir(): Attribute
    {
        return Attribute::set(fn ($v) => Str::upper(trim($v)));
    }

    // ── Auto prefix 62 ─────────────────────────────────────────
    protected function noHp(): Attribute
    {
        return Attribute::set(function ($v) {
            $v = preg_replace('/\D/', '', $v);
            $v = ltrim($v, '0');

            return str_starts_with($v, '62') ? $v : '62'.$v;
        });
    }

    protected function noHpOrtu(): Attribute
    {
        return Attribute::set(function ($v) {
            $v = preg_replace('/\D/', '', $v);
            $v = ltrim($v, '0');

            return str_starts_with($v, '62') ? $v : '62'.$v;
        });
    }

    // ── Generate kode pendaftaran ──────────────────────────────
    public static function generateCode(int $academicYearId): string
    {
        $year = AcademicYear::find($academicYearId);
        $yy = substr($year?->name ?? date('Y'), 2, 2);
        // withTrashed(): pendaftar yang di-soft-delete tetap menyisakan baris dengan
        // registration_code lama. Menghitung hanya baris aktif akan memakai ulang
        // nomor urut itu dan menabrak keunikan kode yang sudah ada.
        $last = static::withTrashed()
            ->where('academic_year_id', $academicYearId)
            ->lockForUpdate()
            ->count();

        return sprintf('SMKA-%s-%04d', $yy, $last + 1);
    }

    // ── Relasi ─────────────────────────────────────────────────
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function wave(): BelongsTo
    {
        return $this->belongsTo(RegistrationWave::class, 'registration_wave_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(RegistrantDocument::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(RegistrantStatusLog::class)->latest('created_at');
    }

    // ── Helper ─────────────────────────────────────────────────
    public static function statusOptions(): array
    {
        return [
            'pending' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
        ];
    }
}
