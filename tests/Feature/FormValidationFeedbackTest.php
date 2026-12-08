<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Database\QueryException;
use Tests\TestCase;

class FormValidationFeedbackTest extends TestCase
{
    public function test_invalid_form_has_indonesian_errors_and_does_not_flash_password(): void
    {
        Route::middleware('web')->post('/_test/form-validation', function (Request $request) {
            $request->validate(['nama_item' => 'required|string|max:25', 'qty' => 'required|integer|min:1']);
            return response()->noContent();
        });

        $this->from('/')->post('/_test/form-validation', ['qty' => 0, 'password' => 'secret'])
            ->assertRedirect('/')->assertSessionHasErrors([
                'nama_item' => 'Kolom nama barang wajib diisi.',
                'qty' => 'Kolom jumlah barang minimal 1.',
            ])->assertSessionMissing('_old_input.password');
    }

    public function test_database_exception_is_not_exposed_to_browser(): void
    {
        Route::middleware('web')->post('/_test/form-database', function () {
            $previous = new \PDOException('private SQL information');
            $previous->errorInfo = ['23505', 0, 'private SQL information'];
            throw new QueryException('pgsql', 'insert into private_table values (?)', ['secret'], $previous);
        });

        $this->from('/')->post('/_test/form-database')
            ->assertRedirect('/')->assertSessionHas('form_failure', 'Data dengan identitas atau nomor yang sama sudah ada. Gunakan nilai lain.');
        $this->postJson('/_test/form-database')->assertStatus(409)
            ->assertExactJson(['message' => 'Data dengan identitas atau nomor yang sama sudah ada. Gunakan nilai lain.']);
    }
}
