<?php

namespace App\Http\Controllers;

use App\Support\AdminWhatsApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class AdminWhatsAppController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->hak_akses === 'admin' && $user->status === 'active', 403);

        $validated = $request->validate([
            'no_whatsapp' => ['present', 'nullable', 'string', 'max:30'],
        ], [
            'no_whatsapp.present' => 'Kolom nomor WhatsApp harus disertakan.',
            'no_whatsapp.string' => 'Nomor WhatsApp harus berupa teks.',
            'no_whatsapp.max' => 'Nomor WhatsApp maksimal 30 karakter termasuk pemisah.',
        ]);

        $input = trim($validated['no_whatsapp'] ?? '');
        $number = $input === '' ? null : AdminWhatsApp::normalize($input);
        if ($input !== '' && $number === null) {
            throw ValidationException::withMessages([
                'no_whatsapp' => 'Nomor WhatsApp tidak valid. Gunakan nomor HP Indonesia dengan awalan 08, 628, atau +628 (10–13 digit dalam format 08).',
            ]);
        }

        if (!Schema::hasColumn('detail_staff', 'no_whatsapp')) {
            return back()->with('form_failure', 'Fitur WhatsApp belum siap. Hubungi pengelola sistem.');
        }

        // Use the authenticated account only; never take the staff ID from the form.
        $staff = DB::table('detail_staff')->where('id_user', $user->id_user);
        if (!$staff->exists()) {
            return back()->with('form_failure', 'Data profil admin tidak ditemukan. Hubungi pengelola sistem.');
        }

        $staff->update(['no_whatsapp' => $number, 'updated_at' => now()]);

        return back()->with('success', $number === null
            ? 'Kontak WhatsApp disembunyikan dari halaman login.'
            : 'Nomor WhatsApp admin berhasil disimpan.');
    }
}
