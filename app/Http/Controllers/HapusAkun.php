<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class HapusAkun extends Controller
{
    public function HapusAkunAdmin($id)
    {

        $user = User::where('id_user', $id)->firstOrFail();
        DB::transaction(function () use ($id, $user) {
            DB::table('detail_staff')->where('id_user', $id)->delete();
            $user->delete();
        });

        return redirect()->back()->with('success', 'Akun berhasil dihapus!');
    }

    public function HapusAkunPeminjam(Request $request)
    {
        try {
            $request->validate([
                'no_identitas' => 'required|string|max:12|exists:peminjam,no_identitas',
            ]);

            // dd($request->all());

            $peminjam = Peminjam::where('no_identitas', $request->no_identitas)->first();
            $user = User::where('id_user', $peminjam->id_user)->first();
            DB::transaction(function () use ($peminjam, $user) {
                $peminjam->delete();
                $user->delete();
            });

            return redirect()->back()->with('success', 'Akun berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('form_failure', \App\Support\FormFailure::message($e, 'akun ini masih terkait peminjaman'));
        }
    }
}
