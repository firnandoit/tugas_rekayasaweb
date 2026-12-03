<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class ContactController extends Controller
{
    private const MAX_MESSAGES_PER_MINUTE = 5;

    public function index(): View
    {
        return view('kontak.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $throttleKey = 'kontak-store:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_MESSAGES_PER_MINUTE)) {
            return back()->withInput()->withErrors([
                'message' => 'Terlalu banyak pesan yang dikirim. Tunggu satu menit lalu coba lagi.',
            ]);
        }

        RateLimiter::hit($throttleKey, 60);

        // Kolom jebakan: manusia tidak melihatnya, bot biasanya mengisinya.
        // Balasan tetap terlihat sukses supaya bot tidak belajar apa pun.
        if ($request->filled('website')) {
            return back()->with('status', 'Pesan Anda telah terkirim. Terima kasih telah menghubungi kami.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($data);

        return back()->with('status', 'Pesan Anda telah terkirim. Terima kasih telah menghubungi kami.');
    }
}
