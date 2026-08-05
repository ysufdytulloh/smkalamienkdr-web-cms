<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use Illuminate\Http\Request;

class SpmbController extends Controller
{
    // Halaman landing SPMB
    public function index()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $programs   = Program::where('is_active', true)->orderBy('order')->get();

        return view('spmb.index', compact('activeYear', 'programs'));
    }

    // Form pendaftaran multi-step
    public function create()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();

        // Cek apakah SPMB sedang dibuka
        if (! $activeYear || ! $activeYear->spmb_open) {
            return redirect()->route('spmb.index')
                ->with('error', 'Pendaftaran SPMB saat ini belum dibuka.');
        }

        $programs = Program::where('is_active', true)->orderBy('order')->get();

        return view('spmb.create', compact('activeYear', 'programs'));
    }

    // Proses simpan pendaftaran
    public function store(Request $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();

        if (! $activeYear || ! $activeYear->spmb_open) {
            return redirect()->route('spmb.index')
                ->with('error', 'Pendaftaran SPMB saat ini belum dibuka.');
        }

        $validated = $request->validate([
            // Data Diri
            'program_id'    => 'required|exists:programs,id',
            'nama_lengkap'  => 'required|string|max:100',
            'tempat_lahir'  => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'asal_sekolah'  => 'required|string|max:100',
            'no_hp'         => 'required|string|max:20',
            'alamat'        => 'required|string',
            'nisn'          => 'nullable|string|max:10',
            'nik'           => 'nullable|string|max:16',
            'no_kk'         => 'nullable|string|max:16',
            'tahun_lulus'   => 'nullable|digits:4',
            'email'         => 'nullable|email|max:100',
            'anak_ke'       => 'nullable|integer',
            'no_akta'       => 'nullable|string|max:50',
            'prestasi'      => 'nullable|string',
            // Data Ortu
            'nama_ibu'      => 'required|string|max:100',
            'nama_ayah'     => 'required|string|max:100',
            'no_hp_ortu'    => 'required|string|max:20',
            'alamat_ortu'   => 'required|string',
            'nik_ibu'       => 'nullable|string|max:16',
            'nik_ayah'      => 'nullable|string|max:16',
            'pendidikan_ibu'  => 'nullable|in:SD,SMP,SMA,D3,S1,S2,S3',
            'pendidikan_ayah' => 'nullable|in:SD,SMP,SMA,D3,S1,S2,S3',
            'pekerjaan_ibu'   => 'nullable|string|max:50',
            'pekerjaan_ayah'  => 'nullable|string|max:50',
            'penghasilan_ortu'=> 'nullable|in:<500rb,500rb-1jt,1jt-3jt,>3jt',
            // Dokumen
            'doc_akta'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'doc_kk'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'doc_ktp_ortu'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'doc_foto'      => 'nullable|file|mimes:jpg,jpeg,png|max:1024',
            'doc_skl'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',
        ]);

        // Generate kode pendaftaran
        $code = Registrant::generateCode($activeYear->id);

        // Simpan data
        $registrant = Registrant::create(array_merge($validated, [
            'academic_year_id'  => $activeYear->id,
            'registration_code' => $code,
            'status'            => 'pending',
            'submitted_at'      => now(),
        ]));

        // Upload dokumen
        $docTypes = ['doc_akta' => 'akta', 'doc_kk' => 'kk', 'doc_ktp_ortu' => 'ktp_ortu', 'doc_foto' => 'foto', 'doc_skl' => 'skl'];
        $namaSiswa = \Illuminate\Support\Str::slug($registrant->nama_lengkap);

        foreach ($docTypes as $field => $type) {
            if ($request->hasFile($field)) {
                $file     = $request->file($field);
                $ext      = $file->getClientOriginalExtension();
                $filename = "{$namaSiswa}-{$type}.{$ext}";
                $path     = $file->storeAs(
                    "spmb/{$activeYear->name}/{$code}",
                    $filename,
                    'public'
                );
                $registrant->documents()->create([
                    'type'          => $type,
                    'file_path'     => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        // TODO: kirim notifikasi WA/Email (nanti Fase 5)

        return redirect()->route('spmb.success', $code);
    }

    // Halaman sukses setelah daftar
    public function success(string $kode)
    {
        $registrant = Registrant::with(['program', 'academicYear'])
            ->where('registration_code', $kode)
            ->firstOrFail();

        return view('spmb.success', compact('registrant'));
    }

    // Cek status pendaftaran
    public function check()
    {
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

        return view('spmb.check', compact('registrant'));
    }

    // Download kartu pendaftaran PDF
    public function card(string $kode)
    {
        $registrant = Registrant::with(['program', 'academicYear', 'documents'])
            ->where('registration_code', $kode)
            ->firstOrFail();

        // TODO: generate PDF (Fase 5)
        return view('spmb.card', compact('registrant'));
    }
}
