{{--
    Dua kolom tersembunyi yang dipasangkan dengan App\Http\Middleware\CegahBot pada
    rute penerimanya (routes/web.php). Bukan pengganti validasi — hanya menyaring bot
    formulir sebelum sempat menulis apa pun ke database.

    1. Isian jebakan: manusia tidak melihatnya (disembunyikan lewat CSS, bukan
       atribut `hidden`, karena sebagian pengisi otomatis melewati field type=hidden
       tapi tetap mengisi field yang sekadar disembunyikan visual).
    2. Waktu render: dikirim terenkripsi supaya tidak bisa dipalsukan dari peramban.
--}}
<div class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
    <label for="{{ \App\Http\Middleware\CegahBot::FIELD_JEBAKAN }}">Alamat situs web (biarkan kosong)</label>
    <input type="text"
           name="{{ \App\Http\Middleware\CegahBot::FIELD_JEBAKAN }}"
           id="{{ \App\Http\Middleware\CegahBot::FIELD_JEBAKAN }}"
           tabindex="-1"
           autocomplete="off">
</div>
<input type="hidden" name="{{ \App\Http\Middleware\CegahBot::FIELD_WAKTU }}" value="{{ encrypt(now()->timestamp) }}">
