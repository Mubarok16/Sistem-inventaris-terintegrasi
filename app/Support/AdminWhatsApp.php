<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class AdminWhatsApp
{
    public static function normalize(string $input): ?string
    {
        $number = preg_replace('/[\s().-]+/', '', trim($input));
        if (str_starts_with($number, '+62')) {
            $number = substr($number, 1);
        } elseif (str_starts_with($number, '08')) {
            $number = '62' . substr($number, 1);
        }

        // Indonesian mobile number in international format, without the plus sign.
        return preg_match('/\A628[1-9][0-9]{7,10}\z/', $number) === 1 ? $number : null;
    }

    public static function publicLinks(): array
    {
        // Landing remains available if deployment runs before the new migration.
        if (!Schema::hasColumn('detail_staff', 'no_whatsapp')) {
            return [];
        }

        $message = rawurlencode('Halo Admin SIPRA, saya ingin meminta bantuan terkait sistem SIPRA.');
        return DB::table('detail_staff')
            ->join('users', 'users.id_user', '=', 'detail_staff.id_user')
            ->where('users.hak_akses', 'admin')
            ->where('users.status', 'active')
            ->whereNotNull('detail_staff.no_whatsapp')
            ->orderBy('detail_staff.id_user')
            ->pluck('detail_staff.no_whatsapp')
            ->map(fn ($number) => self::normalize((string) $number))
            ->filter()
            ->unique()
            ->values()
            ->map(fn ($number) => 'https://wa.me/' . $number . '?text=' . $message)
            ->all();
    }
}
