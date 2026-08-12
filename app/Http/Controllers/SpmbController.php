<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrantRequest;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Throwable;

class SpmbController extends Controller
{
    /**
     * Peta field formulir ke kolom `type` di registrant_documents.
     * Harus sama persis dengan RegistrantResource::DOC_TYPES supaya berkas dari
     * calon siswa dan dari petugas admin masuk ke tempat yang sama.
     */
    private const DOC_TYPES = [
        'doc_akta' => 'akta',
        'doc_kk' => 'kk',
        'doc_ktp_ortu' => 'ktp_ortu',
        'doc_foto' => 'foto',
        'doc_skl' => 'skl',
        'doc_dtks' => 'dtks',
        'doc_bukti_bayar' => 'bukti_bayar',
    ];

    // Halaman landing SPMB
    public function index()
    {
        $this->seo(
            'SPMB',
            'Jadwal gelombang, alur pendaftaran, dan syarat masuk SMK Al-Amien Kediri. Pendaftaran dapat dilakukan online.',
        );

        $activeYear = AcademicYear::where('is_active', true)->with('registrationWaves')->first();
        $programs = Program::where('is_active', true)->orderBy('order')->withCount([
            'registrants' => fn ($q) => $activeYear ? $q->where('academic_year_id', $activeYear->id) : $q->whereRaw('1=0'),
        ])->get();

        return view('spmb.index', compact('activeYear', 'programs'));
    }

    // Form pendaftaran multi-step
    public function create()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();

        if (! $activeYear || ! $activeYear->spmb_open || $activeYear->terkunci()) {
            return redirect()->route('spmb.index')
                ->with('error', 'Pendaftaran SPMB saat ini belum dibuka.');
        }

        $this->seo(
            'Formulir Pendaftaran SPMB',
            'Isi formulir pendaftaran SMK Al-Amien Kediri secara online. Berkas dapat diunggah langsung atau disusulkan.',
        );

        $programs = Program::where('is_active', true)->orderBy('order')->get();

        return view('spmb.create', compact('activeYear', 'programs'));
    }

    // Proses simpan pendaftaran
    public function store(StoreRegistrantRequest $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();

        if (! $activeYear || ! $activeYear->spmb_open) {
            return redirect()->route('spmb.index')
                ->with('error', 'Pendaftaran SPMB saat ini belum dibuka.');
        }

        // Diperiksa terpisah dari penjagaan di Registrant::booted() (yang hanya
        // menjaga updating/deleting) karena di sini pendaftaran baru perlu ditolak
        // sebelum berkas sempat diunggah, bukan setelah baris gagal disimpan.
        if ($activeYear->terkunci()) {
            return redirect()->route('spmb.index')
                ->with('error', "Pendaftaran untuk tahun ajaran {$activeYear->name} sudah dikunci.");
        }

        $validated = $request->validated();
        $documentInputs = Arr::only($validated, array_keys(self::DOC_TYPES));
        $registrantData = Arr::except($validated, array_keys(self::DOC_TYPES));

        // Path berkas yang sudah tertulis ke disk, ditampung di luar transaksi supaya
        // tetap terjangkau di blok catch kalau transaksinya gagal di tengah jalan.
        $writtenPaths = [];

        try {
            // Dibungkus transaksi supaya lockForUpdate() di Registrant::generateCode() benar-benar
            // efektif — tanpa transaksi aktif, dua pendaftaran yang masuk bersamaan bisa
            // mendapat registration_code yang sama dan salah satunya gagal disimpan.
            $registrant = DB::transaction(function () use ($request, $registrantData, $activeYear, &$writtenPaths) {
                $code = Registrant::generateCode($activeYear->id);

                $registrant = Registrant::create([
                    ...$registrantData,
                    'academic_year_id' => $activeYear->id,
                    'registration_code' => $code,
                    'status' => 'pending',
                    'submitted_at' => now(),
                ]);

                $namaSiswa = Str::slug($registrant->nama_lengkap);

                foreach (self::DOC_TYPES as $field => $type) {
                    if ($request->hasFile($field)) {
                        $file = $request->file($field);
                        $ext = $file->getClientOriginalExtension();
                        $filename = "{$namaSiswa}-{$type}.{$ext}";
                        $path = $file->storeAs(
                            "spmb/{$activeYear->name}/{$code}",
                            $filename,
                            'spmb'
                        );
                        $writtenPaths[] = $path;
                        $registrant->documents()->create([
                            'type' => $type,
                            'file_path' => $path,
                            'original_name' => $file->getClientOriginalName(),
                        ]);
                    }
                }

                return $registrant;
            });
        } catch (Throwable $e) {
            // Transaksi database sudah berguling balik sendiri. Ini membersihkan
            // berkas yang sempat tertulis ke disk sebelum kegagalan terjadi, supaya
            // tidak ada berkas tanpa pemilik tertinggal — DB dan disk sama-sama
            // kembali ke keadaan sebelum permintaan ini.
            if ($writtenPaths !== []) {
                Storage::disk('spmb')->delete($writtenPaths);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Pendaftaran gagal disimpan karena kendala teknis saat mengunggah berkas. Silakan coba lagi.');
        }

        // TODO: kirim notifikasi WA/Email — menunggu keputusan penyedia layanan.

        return redirect()->route('spmb.success', $registrant->registration_code);
    }

    // Halaman sukses setelah daftar
    public function success(string $kode)
    {
        $this->seo('Pendaftaran Berhasil');

        $registrant = Registrant::with(['program', 'academicYear'])
            ->where('registration_code', $kode)
            ->firstOrFail();

        return view('spmb.success', compact('registrant'));
    }

    // Cek status pendaftaran
    public function check()
    {
        $this->seo(
            'Cek Status Pendaftaran',
            'Masukkan kode pendaftaran untuk melihat status seleksi SPMB SMK Al-Amien Kediri.',
        );

        return view('spmb.check');
    }

    public function doCheck(Request $request)
    {
        $request->validate([
            'kode' => 'required|string',
        ]);

        $registrant = Registrant::with(['program', 'academicYear'])
            ->where('registration_code', strtoupper($request->kode))
            ->first();

        $searched = true;

        $this->seo('Cek Status Pendaftaran');

        return view('spmb.check', compact('registrant', 'searched'));
    }

    // Halaman kartu peserta (versi web, sebelum diunduh sebagai PDF)
    public function card(string $kode)
    {
        $this->seo('Kartu Peserta SPMB');

        $registrant = Registrant::with(['program', 'academicYear', 'documents'])
            ->where('registration_code', $kode)
            ->firstOrFail();

        return view('spmb.card', compact('registrant'));
    }

    // Unduh kartu peserta sebagai PDF, lengkap dengan QR kode pendaftaran
    public function cardPdf(string $kode)
    {
        $registrant = Registrant::with(['program', 'academicYear'])
            ->where('registration_code', $kode)
            ->firstOrFail();

        $qr = base64_encode(
            QrCode::format('png')->size(240)->margin(1)->errorCorrection('M')->generate($registrant->registration_code)
        );

        // Sebelumnya kertas ukuran kecil ala ID card ([0,0,420,620]) — direvisi
        // ke A4 penuh (diminta user, konsisten sama dokumen cetak SPMB lainnya
        // yang semua sudah pakai kop resmi + Times New Roman di kertas A4).
        $pdf = Pdf::loadView('spmb.card-pdf', compact('registrant', 'qr'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("kartu-peserta-{$registrant->registration_code}.pdf");
    }
}
