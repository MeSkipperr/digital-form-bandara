<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScanQrControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_scan_offers_photo_capture_for_pages_opened_over_http(): void
    {
        $this->actingAs(Pengguna::factory()->create(['id' => 'petugas-uji']));

        $this->get(route('petugas.scan'))
            ->assertOk()
            ->assertSee('type="file" id="inputFotoQr" accept="image/*" capture="environment"', false)
            ->assertSeeText('Ambil Foto QR');
    }
}
