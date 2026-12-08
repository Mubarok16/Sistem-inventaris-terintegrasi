<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

final class FormFailure
{
    public static function databaseMessage(QueryException $exception): string
    {
        $state = (string) ($exception->errorInfo[0] ?? $exception->getCode());
        return match ($state) {
            '23505' => 'Data dengan identitas atau nomor yang sama sudah ada. Gunakan nilai lain.',
            '23503' => 'Data yang dipilih tidak tersedia atau masih terkait dengan data lain. Periksa kembali pilihan Anda.',
            '23502' => 'Ada informasi wajib yang belum diisi. Lengkapi formulir terlebih dahulu.',
            '22001' => 'Teks yang dimasukkan terlalu panjang. Persingkat isian lalu coba kembali.',
            '22P02', '22003', '22007', '22008', '23514' => 'Format, jumlah, atau tanggal yang dimasukkan tidak sesuai. Periksa kembali isian Anda.',
            default => 'Data belum dapat diproses. Periksa apakah perubahan sudah tersimpan sebelum mencoba kembali, atau hubungi admin.',
        };
    }

    public static function message(\Throwable $exception, string $fallback): string
    {
        if ($exception instanceof ValidationException) {
            throw $exception;
        }

        report($exception);

        if ($exception instanceof QueryException) {
            return self::databaseMessage($exception);
        }

        return $fallback;
    }

    public static function handles(Request $request): bool
    {
        return in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
            && !$request->is('telegram/webhook');
    }

    public static function response(Request $request, string $message, int $status = 500)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return back()->with('form_failure', $message)
            ->withInput($request->except(['password', 'password_confirmation', 'current_password', '_token']));
    }
}
