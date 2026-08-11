<?php

namespace App\Http\Requests;

use App\Models\AcademicYear;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrantRequest extends FormRequest
{
    /**
     * Pendaftaran publik — semua orang boleh mengisi form ini.
     * Pembukaan/penutupan gelombang dicek di controller (butuh $academicYear dari DB).
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Data Diri
            'program_id' => 'required|exists:programs,id',
            'nama_lengkap' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'asal_sekolah' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'nisn' => 'nullable|string|max:10',
            'nik' => 'nullable|string|max:16',
            'no_kk' => 'nullable|string|max:16',
            'tahun_lulus' => 'nullable|digits:4',
            'email' => 'nullable|email|max:100',
            'anak_ke' => 'nullable|integer|min:1',
            'no_akta' => 'nullable|string|max:50',
            'prestasi' => 'nullable|string',

            // Data Orang Tua
            'nama_ibu' => 'required|string|max:100',
            'nama_ayah' => 'required|string|max:100',
            'no_hp_ortu' => 'required|string|max:20',
            'alamat_ortu' => 'required|string',
            'nik_ibu' => 'nullable|string|max:16',
            'nik_ayah' => 'nullable|string|max:16',
            'pendidikan_ibu' => 'nullable|in:SD,SMP,SMA,D3,S1,S2,S3',
            'pendidikan_ayah' => 'nullable|in:SD,SMP,SMA,D3,S1,S2,S3',
            'pekerjaan_ibu' => 'nullable|string|max:50',
            'pekerjaan_ayah' => 'nullable|string|max:50',
            'penghasilan_ortu' => 'nullable|in:<500rb,500rb-1jt,1jt-3jt,>3jt',

            // Dokumen — maksimal 1MB, format sesuai jenis berkas
            'doc_akta' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'doc_kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'doc_ktp_ortu' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'doc_foto' => 'nullable|file|mimes:jpg,jpeg,png|max:1024',
            'doc_skl' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'doc_dtks' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',

            // Wajib cuma kalau tahun ajaran aktif menyalakan biaya pendaftaran
            // (AcademicYear::wajib_bayar) — sengaja query ulang di sini (bukan
            // dioper dari controller) karena FormRequest divalidasi sebelum
            // method controller sempat jalan.
            'doc_bukti_bayar' => [
                Rule::requiredIf(fn () => (bool) AcademicYear::where('is_active', true)->value('wajib_bayar')),
                'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:1024',
            ],

            // Penjagaan server, bukan cuma JS — kalau JS dimatikan/diakali,
            // kiriman tanpa centang kebijakan privasi tetap ditolak di sini.
            // "accepted" bawaan Laravel menerima nilai "1"/"yes"/"on"/true.
            'setuju_privasi' => 'accepted',
        ];
    }

    public function attributes(): array
    {
        return [
            'program_id' => 'jurusan',
            'nama_lengkap' => 'nama lengkap',
            'tempat_lahir' => 'tempat lahir',
            'tanggal_lahir' => 'tanggal lahir',
            'jenis_kelamin' => 'jenis kelamin',
            'asal_sekolah' => 'asal sekolah',
            'no_hp' => 'nomor HP',
            'nama_ibu' => 'nama ibu',
            'nama_ayah' => 'nama ayah',
            'no_hp_ortu' => 'nomor HP orang tua',
            'alamat_ortu' => 'alamat orang tua',
            'setuju_privasi' => 'persetujuan kebijakan privasi',
            'doc_bukti_bayar' => 'bukti pembayaran',
        ];
    }
}
