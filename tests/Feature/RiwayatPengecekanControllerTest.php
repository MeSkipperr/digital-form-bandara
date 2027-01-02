<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\FormAlat;
use App\Models\KategoriAlat;
use App\Models\Pengguna;
use App\Models\RiwayatPengecekan;
use App\Models\TemplateForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RiwayatPengecekanControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(Pengguna::factory()->admin()->create(['id' => 'admin-uji']));
    }

    public function test_index_lists_riwayat_with_the_design_content(): void
    {
        $alat = Alat::factory()->create(['id' => 'XRAY-01', 'model' => 'Xray Pro Max']);
        $template = TemplateForm::factory()->create(['nama' => 'Form Xray Atas', 'path_gambar' => null]);
        $formAlat = FormAlat::factory()->for($alat, 'alat')->for($template, 'templateForm')->create();
        RiwayatPengecekan::factory()->for($formAlat, 'formAlat')->for(Pengguna::factory()->create(['id' => 'yoga001']), 'pengguna')
            ->bagus()->create(['catatan' => 'Pengecekan rutin selesai.', 'dicek_pada' => '2026-11-14 09:20:00']);

        $this->get(route('admin.riwayat.index'))
            ->assertOk()
            ->assertSeeText([
                'Inspeksi Alat / Riwayat', 'Riwayat Pengecekan', 'Waktu Pengecekan', 'Di Cek Oleh',
                '14/11/2026 09:20', 'Bagus', 'Form Xray Atas', 'XRAY-01', 'Xray Pro Max', 'Pengecekan rutin selesai.', 'yoga001', 'Detail',
                'Detail Riwayat Pengecekan', 'CHK-20261114-', 'Informasi Pengecekan', 'XRAY-01 — Xray Pro Max',
                'Gambar Form', 'Belum ada gambar form.', 'Tutup', 'Lihat Detail Alat',
                'Menampilkan 1 dari 1 catatan riwayat',
            ]);
    }

    public function test_detail_shows_template_form_image_from_public_storage(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('template-form/ETD.jpeg', 'gambar');
        $template = TemplateForm::factory()->create(['path_gambar' => 'template-form/ETD.jpeg']);
        RiwayatPengecekan::factory()->for(FormAlat::factory()->for($template, 'templateForm'), 'formAlat')->create();

        $this->get(route('admin.riwayat.index'))
            ->assertOk()
            ->assertSee('src="/storage/template-form/ETD.jpeg"', false)
            ->assertDontSeeText('Belum ada gambar form.');
    }

    public function test_detail_links_to_the_pdf_report_only_when_one_is_stored(): void
    {
        Storage::fake('local');
        $punyaPdf = RiwayatPengecekan::factory()->bagus()->create();
        $tanpaPdf = RiwayatPengecekan::factory()->bagus()->create();
        Storage::disk('local')->put("laporan-pdf/2026-11-14_09-20_XRAY-01_{$punyaPdf->kode()}.pdf", 'pdf');

        $this->get(route('admin.riwayat.index'))
            ->assertOk()
            ->assertSee(route('admin.riwayat.pdf', $punyaPdf))
            ->assertDontSee(route('admin.riwayat.pdf', $tanpaPdf));
    }

    public function test_admin_downloads_the_pdf_report_of_a_riwayat(): void
    {
        Storage::fake('local');
        $riwayat = RiwayatPengecekan::factory()->bagus()->create();
        $namaFile = "2026-11-14_09-20_XRAY-01_{$riwayat->kode()}.pdf";
        Storage::disk('local')->put("laporan-pdf/{$namaFile}", 'pdf');

        $this->get(route('admin.riwayat.pdf', $riwayat))
            ->assertOk()
            ->assertDownload($namaFile);
    }

    public function test_pdf_download_returns_404_when_there_is_no_report(): void
    {
        Storage::fake('local');
        $riwayat = RiwayatPengecekan::factory()->bagus()->create();

        $this->get(route('admin.riwayat.pdf', $riwayat))->assertNotFound();
    }

    public function test_petugas_cannot_download_a_pdf_report(): void
    {
        $riwayat = RiwayatPengecekan::factory()->bagus()->create();

        $this->actingAs(Pengguna::factory()->create())
            ->get(route('admin.riwayat.pdf', $riwayat))
            ->assertForbidden();
    }

    public function test_guest_cannot_download_a_pdf_report(): void
    {
        $riwayat = RiwayatPengecekan::factory()->bagus()->create();
        auth()->logout();

        $this->get(route('admin.riwayat.pdf', $riwayat))->assertRedirect(route('login'));
    }

    public function test_detail_links_to_the_drive_url(): void
    {
        RiwayatPengecekan::factory()->create(['url_drive' => 'https://drive.google.com/drive/folders/abc123']);

        $this->get(route('admin.riwayat.index'))
            ->assertOk()
            ->assertSee('href="https://drive.google.com/drive/folders/abc123"', false)
            ->assertSeeText('Buka Drive');
    }

    public function test_detail_hides_the_drive_button_without_a_web_url(): void
    {
        RiwayatPengecekan::factory()->create(['url_drive' => null]);
        RiwayatPengecekan::factory()->create(['url_drive' => 'javascript:alert(1)']);

        $this->get(route('admin.riwayat.index'))
            ->assertOk()
            ->assertSeeText('Google Drive')
            ->assertDontSeeText('Buka Drive')
            ->assertDontSee('javascript:alert(1)', false);
    }

    public function test_pending_riwayat_without_petugas_still_renders(): void
    {
        RiwayatPengecekan::factory()->tertunda()->create();

        $this->get(route('admin.riwayat.index'))->assertOk()->assertSeeText('Tertunda');
    }

    public function test_riwayat_keeps_its_form_when_the_alat_is_deleted(): void
    {
        $alat = Alat::factory()->create(['id' => 'XRAY-01', 'model' => 'Xray Pro Max']);
        $template = TemplateForm::factory()->create(['nama' => 'Form Xray Atas']);
        $riwayat = RiwayatPengecekan::factory()->for(FormAlat::factory()->for($alat)->for($template, 'templateForm'), 'formAlat')->bagus()->create();

        $alat->delete();

        $this->assertNull($riwayat->fresh()->formAlat->alat);
        $this->get(route('admin.riwayat.index'))
            ->assertOk()
            ->assertSeeText('Form Xray Atas')
            ->assertDontSeeText(['XRAY-01', 'Xray Pro Max', 'Lihat Detail Alat']);
    }

    public function test_riwayat_keeps_its_alat_when_the_template_form_is_deleted(): void
    {
        $alat = Alat::factory()->create(['id' => 'XRAY-01']);
        $template = TemplateForm::factory()->create(['nama' => 'Form Xray Atas']);
        $riwayat = RiwayatPengecekan::factory()->for(FormAlat::factory()->for($alat)->for($template, 'templateForm'), 'formAlat')->bagus()->create();

        $template->delete();

        $this->assertNull($riwayat->fresh()->formAlat->templateForm);
        $this->get(route('admin.riwayat.index'))
            ->assertOk()
            ->assertSeeText(['XRAY-01', 'Lihat Detail Alat'])
            ->assertDontSeeText('Form Xray Atas');
    }

    public function test_riwayat_and_form_alat_stay_when_the_pengguna_is_deleted(): void
    {
        $pengguna = Pengguna::factory()->create(['id' => 'yoga001']);
        $riwayat = RiwayatPengecekan::factory()->for($pengguna, 'pengguna')->bagus()->create();

        $pengguna->delete();

        $this->assertDatabaseHas('riwayat_pengecekan', ['id' => $riwayat->id, 'id_pengguna' => null]);
        $this->get(route('admin.riwayat.index'))->assertOk()->assertDontSeeText('yoga001');
    }

    public function test_riwayat_still_renders_when_its_form_alat_is_deleted(): void
    {
        $riwayat = RiwayatPengecekan::factory()->bagus()->create(['catatan' => 'catatan-yatim']);

        $riwayat->formAlat->delete();

        $this->assertDatabaseHas('riwayat_pengecekan', ['id' => $riwayat->id, 'id_form_alat' => null]);
        $this->get(route('admin.riwayat.index'))->assertOk()->assertSeeText('catatan-yatim');
    }

    public function test_index_shows_empty_state(): void
    {
        $this->get(route('admin.riwayat.index'))
            ->assertOk()
            ->assertSee('Tidak ada riwayat pengecekan yang cocok dengan filter.');
    }

    public function test_filters_by_kategori_status_and_search(): void
    {
        $kategoriXray = KategoriAlat::factory()->create(['nama' => 'X-Ray']);
        $kategoriEtd = KategoriAlat::factory()->create(['nama' => 'ETD']);
        $formA = FormAlat::factory()
            ->for(Alat::factory()->for($kategoriXray, 'kategoriAlat')->create(['id' => 'XRAY-01', 'model' => 'Xray Pro Max']), 'alat')
            ->for(TemplateForm::factory()->create(['nama' => 'Form Xray Atas']), 'templateForm')
            ->create();
        $formB = FormAlat::factory()
            ->for(Alat::factory()->for($kategoriEtd, 'kategoriAlat')->create(['id' => 'ETD-01', 'model' => 'ETD 900']), 'alat')
            ->for(TemplateForm::factory()->create(['nama' => 'Form Uji Fungsi ETD']), 'templateForm')
            ->create();

        RiwayatPengecekan::factory()->for($formA, 'formAlat')->for(Pengguna::factory()->create(['id' => 'yoga001']), 'pengguna')
            ->bagus()->create(['catatan' => 'catatan-alfa']);
        RiwayatPengecekan::factory()->for($formB, 'formAlat')->for(Pengguna::factory()->create(['id' => 'made002']), 'pengguna')
            ->kurangBagus()->create(['catatan' => 'catatan-beta']);

        $this->get(route('admin.riwayat.index', ['status' => 'bagus']))->assertSee('catatan-alfa')->assertDontSee('catatan-beta');
        $this->get(route('admin.riwayat.index', ['kategori' => $kategoriEtd->id]))->assertSee('catatan-beta')->assertDontSee('catatan-alfa');
        $this->get(route('admin.riwayat.index', ['cari' => 'Uji Fungsi']))->assertSee('catatan-beta')->assertDontSee('catatan-alfa');
        $this->get(route('admin.riwayat.index', ['cari' => 'Pro Max']))->assertSee('catatan-alfa')->assertDontSee('catatan-beta');
        $this->get(route('admin.riwayat.index', ['cari' => 'ETD-01']))->assertSee('catatan-beta')->assertDontSee('catatan-alfa');
        $this->get(route('admin.riwayat.index', ['cari' => 'made002']))->assertSee('catatan-beta')->assertDontSee('catatan-alfa');
    }

    public function test_index_lists_pending_first_then_other_checks_from_newest_to_oldest(): void
    {
        $formLama = FormAlat::factory()->for(TemplateForm::factory()->create(['nama' => 'Form Lama']), 'templateForm')->create();
        $formTerlewati = FormAlat::factory()->for(TemplateForm::factory()->create(['nama' => 'Form Terlewati']), 'templateForm')->create();
        $formBaru = FormAlat::factory()->for(TemplateForm::factory()->create(['nama' => 'Form Baru']), 'templateForm')->create();
        $formTertunda = FormAlat::factory()->for(TemplateForm::factory()->create(['nama' => 'Form Tertunda']), 'templateForm')->create();

        RiwayatPengecekan::factory()->for($formLama, 'formAlat')->bagus()->create(['dicek_pada' => now()->subDays(3)]);
        RiwayatPengecekan::factory()->for($formTerlewati, 'formAlat')->terlewati()->create(['dicek_pada' => null, 'dibuat_pada' => now()->subDays(2)]);
        RiwayatPengecekan::factory()->for($formBaru, 'formAlat')->kurangBagus()->create(['dicek_pada' => now()->subDay()]);
        RiwayatPengecekan::factory()->for($formTertunda, 'formAlat')->tertunda()->create(['dibuat_pada' => now()]);

        $this->get(route('admin.riwayat.index'))
            ->assertSeeInOrder(['Form Tertunda', 'Form Baru', 'Form Terlewati', 'Form Lama']);
    }

    public function test_index_paginates(): void
    {
        RiwayatPengecekan::factory()->count(27)->create();

        $this->get(route('admin.riwayat.index'))
            ->assertSeeText('Menampilkan 25 dari 27 catatan riwayat')
            ->assertSee('aria-label="Halaman berikutnya"', false);
        $this->get(route('admin.riwayat.index', ['halaman' => 2]))->assertSeeText('Menampilkan 2 dari 27 catatan riwayat');
    }
}
