<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    private const SUCCESS = 'Pesan Anda berhasil dikirim. Kami akan segera menghubungi Anda.';

    public function index()
    {
        $branches = Branch::active()->orderBy('name')->get();

        return view('customer.kontak.index', compact('branches'));
    }

    public function store(Request $request)
    {
        // 1. Honeypot: kolom "website" disembunyikan dari manusia. Bot yang mengisinya dianggap
        //    sukses (agar tidak belajar) tetapi pesannya tidak disimpan.
        if (filled($request->input('website'))) {
            $this->audit('spam_honeypot', $request);

            return $this->ok();
        }

        // 2. Rapikan input: buang tag HTML dan karakter kontrol sebelum divalidasi.
        $request->merge([
            'name'    => $this->clean($request->input('name')),
            'email'   => trim((string) $request->input('email')),
            'phone'   => $this->clean($request->input('phone')),
            'subject' => $this->clean($request->input('subject'), false),
            'message' => $this->clean($request->input('message'), true),
        ]);

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => ['nullable', 'regex:/^[0-9+\s().-]{8,20}$/'],
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:5|max:5000',
        ], ['phone.regex' => 'Nomor telepon tidak valid. Gunakan angka, misalnya 08123456789.']);

        // 3. Waktu isi form: terlalu cepat = bot; tidak ada atau kedaluwarsa = minta muat ulang.
        $age = $this->formAge($request->input('_t'));
        if ($age === null || $age > 86400) {
            throw ValidationException::withMessages(['message' => 'Formulir sudah kedaluwarsa. Muat ulang halaman lalu kirim lagi.']);
        }
        if ($age < 3) {
            $this->audit('spam_terlalu_cepat', $request);

            return $this->ok();
        }

        // 4. Spam tautan: pesan wajar jarang berisi banyak link.
        if (preg_match_all('~(https?://|www\.)~i', $validated['message'] . ' ' . $validated['subject']) > 2) {
            $this->audit('spam_tautan', $request);
            throw ValidationException::withMessages(['message' => 'Pesan tidak boleh berisi lebih dari 2 tautan.']);
        }

        // 5. Pesan yang sama persis dari email yang sama dalam 10 menit: abaikan.
        $fingerprint = 'contact:dup:' . sha1(Str::lower($validated['email']) . '|' . $validated['message']);
        if (!Cache::add($fingerprint, 1, now()->addMinutes(10))) {
            $this->audit('spam_duplikat', $request);

            return $this->ok();
        }

        ContactMessage::create($validated);

        return $this->ok();
    }

    private function ok()
    {
        return back()->with('success', self::SUCCESS);
    }

    /** Buang tag HTML & karakter kontrol. Subjek/nama dijadikan satu baris; pesan boleh multi-baris. */
    private function clean(mixed $value, bool $multiline = false): string
    {
        $v = strip_tags((string) $value);
        $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';

        return trim($multiline ? $v : preg_replace('/\s+/u', ' ', $v));
    }

    /** Umur form dalam detik dari stempel waktu terenkripsi; null bila tidak ada/rusak. */
    private function formAge(mixed $stamp): ?int
    {
        if (!is_string($stamp) || $stamp === '') {
            return null;
        }
        try {
            return now()->timestamp - (int) Crypt::decryptString($stamp);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** Catatan upaya spam di storage/logs/kontak-*.log (14 hari). */
    private function audit(string $type, Request $request): void
    {
        try {
            Log::build(['driver' => 'daily', 'path' => storage_path('logs/kontak.log'), 'days' => 14])
                ->info($type, ['email' => Str::limit((string) $request->input('email'), 80, '…'), 'ip' => $request->ip()]);
        } catch (\Throwable $e) {
            // pencatatan tidak boleh mengganggu respons
        }
    }
}
