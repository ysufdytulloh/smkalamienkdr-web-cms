<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        $this->seo(
            'Kontak',
            'Alamat, telepon, dan email SMK Al-Amien Kediri untuk pertanyaan seputar pendaftaran, jurusan, dan kegiatan sekolah.',
        );

        return view('contact.show');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Pesan Anda berhasil terkirim! Kami akan segera merespons.');
    }
}
