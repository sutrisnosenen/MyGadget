<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\WhatsApp;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'whatsappNumber' => WhatsApp::display(),
            'exampleLink' => WhatsApp::generalLink(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'whatsapp_number' => ['required', 'string', 'max:20'],
        ], [
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $number = $this->normalizeNumber($data['whatsapp_number']);

        if ($number === null) {
            return back()
                ->withInput()
                ->withErrors(['whatsapp_number' => 'Nomor tidak valid. Gunakan format 08xx atau 628xx, contoh 085185621387.']);
        }

        Setting::put('whatsapp_number', $number);

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Nomor WhatsApp sales berhasil diperbarui menjadi '.$number.'.');
    }

    /** Ubah 08xx / +62 8xx menjadi 628xx. */
    private function normalizeNumber(string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        // Nomor seluler Indonesia: 62 diikuti 8 dan 7-11 angka lagi.
        if (! preg_match('/^628[1-9][0-9]{6,11}$/', $digits)) {
            return null;
        }

        return $digits;
    }
}
