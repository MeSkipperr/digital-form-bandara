<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_logins_from_one_ip_are_not_rate_limited(): void
    {
        $daftarPetugas = Pengguna::factory()->count(8)->create();

        foreach ($daftarPetugas as $petugas) {
            $this->post(route('login.post'), ['id' => $petugas->id, 'password' => 'password'])
                ->assertRedirect(route('petugas.beranda'));

            $this->post(route('logout'));
        }
    }

    public function test_rejects_the_correct_password_after_five_failed_attempts_on_one_account(): void
    {
        Pengguna::factory()->create(['id' => 'petugas-uji']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.post'), ['id' => 'petugas-uji', 'password' => 'salah']);
        }

        $this->post(route('login.post'), ['id' => 'petugas-uji', 'password' => 'password'])
            ->assertSessionHasErrors('id');
        $this->assertGuest();
    }

    public function test_blocks_an_ip_after_thirty_failed_attempts_across_accounts(): void
    {
        Pengguna::factory()->create(['id' => 'petugas-uji']);

        for ($i = 0; $i < 30; $i++) {
            $this->post(route('login.post'), ['id' => "tidak-ada-{$i}", 'password' => 'salah']);
        }

        $this->post(route('login.post'), ['id' => 'petugas-uji', 'password' => 'password'])
            ->assertSessionHasErrors('id');
        $this->assertGuest();
    }

    public function test_ignores_a_remember_field_because_remembering_is_not_supported(): void
    {
        $petugas = Pengguna::factory()->create();

        $this->post(route('login.post'), ['id' => $petugas->id, 'password' => 'password', 'remember' => '1'])
            ->assertRedirect(route('petugas.beranda'));
        $this->assertAuthenticatedAs($petugas);
    }
}
