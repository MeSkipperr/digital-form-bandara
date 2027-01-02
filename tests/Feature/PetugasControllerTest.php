<?php

namespace Tests\Feature;

use App\Models\FormAlat;
use App\Models\Pengguna;
use App\Models\RiwayatPengecekan;
use App\Models\Tugas;
use App\Services\GoogleDriveService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use Tests\TestCase;

class PetugasControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_submitting_a_checklist_stores_the_pdf_report_on_the_private_disk_only(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $this->mock(GoogleDriveService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('uploadPdf')->once()->andReturn('https://drive.google.com/file/d/abc/view');
        });
        $formAlat = FormAlat::factory()->create();
        $tugas = Tugas::factory()->create(['id_template_form' => $formAlat->id_template_form]);
        $riwayat = RiwayatPengecekan::factory()->tertunda()->for($formAlat, 'formAlat')->create();
        $this->actingAs(Pengguna::factory()->create());

        $this->post(route('petugas.simpan', $formAlat->kodeTerenkripsi()), ['jawaban' => [$tugas->id => 'bagus']])
            ->assertRedirect(route('petugas.beranda'))
            ->assertSessionHas('success');

        $riwayat->refresh();
        $this->assertSame('bagus', $riwayat->status);
        $this->assertNotNull($riwayat->pathPdf());
        Storage::disk('local')->assertExists($riwayat->pathPdf());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
