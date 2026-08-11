<?php

namespace App\Http\Controllers;

class PrivacyPolicyController extends Controller
{
    public function __invoke()
    {
        $this->seo(
            'Kebijakan Privasi',
            'Bagaimana data calon siswa dan orang tua yang mendaftar SPMB dikumpulkan, disimpan, dan dijaga.',
        );

        return view('kebijakan-privasi');
    }
}
