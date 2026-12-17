<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Modules\Peminjaman\Models\Peminjaman;
use Tests\TestCase;

class PeminjamanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    private function dataPeminjaman(array $overrides = []): array
    {
        return [
            'nama_peminjam' => 'Budi Santoso',
            'judul_buku' => 'Laskar Pelangi',
            'tanggal_pinjam' => '2026-12-10',
            'tanggal_kembali' => '2026-12-17',
            'status' => 'Dipinjam',
            ...$overrides,
        ];
    }

    public function test_index_renders_the_react_page_of_the_module()
    {
        $this->get('/peminjaman')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Peminjaman::index', false));
    }

    public function test_data_endpoint_returns_loans_as_json()
    {
        Peminjaman::factory()->count(3)->create();

        $this->getJson('/peminjaman/data')->assertOk()->assertJsonCount(3);
    }

    public function test_store_returns_422_when_the_form_is_empty()
    {
        $this->postJson('/peminjaman', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nama_peminjam', 'judul_buku', 'tanggal_pinjam', 'tanggal_kembali', 'status', 'berkas']);
    }

    public function test_return_date_cannot_be_before_the_loan_date_and_status_must_be_valid()
    {
        $this->postJson('/peminjaman', $this->dataPeminjaman([
            'tanggal_kembali' => '2026-12-01',
            'status' => 'Hilang',
            'berkas' => UploadedFile::fake()->image('bukti.png'),
        ]))->assertStatus(422)->assertJsonValidationErrors(['tanggal_kembali', 'status']);
    }

    public function test_store_saves_the_data_and_the_uploaded_file()
    {
        $this->postJson('/peminjaman', $this->dataPeminjaman([
            'berkas' => UploadedFile::fake()->image('bukti_budi.png'),
        ]))->assertOk()->assertJson(['success' => 'Data peminjaman berhasil disimpan.']);

        $peminjaman = Peminjaman::first();

        $this->assertSame('bukti_budi.png', $peminjaman->nama_berkas);
        Storage::disk('public')->assertExists($peminjaman->berkas);
    }

    public function test_zip_file_and_files_over_2_mb_are_rejected()
    {
        $this->postJson('/peminjaman', $this->dataPeminjaman([
            'berkas' => UploadedFile::fake()->create('berkas.zip', 100),
        ]))->assertStatus(422)->assertJsonValidationErrors('berkas');

        $this->postJson('/peminjaman', $this->dataPeminjaman([
            'berkas' => UploadedFile::fake()->create('besar.pdf', 3000, 'application/pdf'),
        ]))->assertStatus(422)->assertJsonValidationErrors('berkas');
    }

    public function test_update_replaces_the_old_file()
    {
        $this->postJson('/peminjaman', $this->dataPeminjaman([
            'berkas' => UploadedFile::fake()->image('lama.png'),
        ]));

        $peminjaman = Peminjaman::first();
        $oldPath = $peminjaman->berkas;

        $this->postJson("/peminjaman/{$peminjaman->id}", $this->dataPeminjaman([
            '_method' => 'PUT',
            'status' => 'Dikembalikan',
            'berkas' => UploadedFile::fake()->create('bukti_baru.pdf', 100, 'application/pdf'),
        ]))->assertOk();

        Storage::disk('public')->assertMissing($oldPath);
        $this->assertSame('Dikembalikan', $peminjaman->fresh()->status);
    }

    public function test_update_without_a_new_file_keeps_the_old_file()
    {
        $this->postJson('/peminjaman', $this->dataPeminjaman([
            'berkas' => UploadedFile::fake()->image('lama.png'),
        ]));

        $peminjaman = Peminjaman::first();

        $this->postJson("/peminjaman/{$peminjaman->id}", $this->dataPeminjaman([
            '_method' => 'PUT',
            'judul_buku' => 'Buku Lain',
        ]))->assertOk();

        Storage::disk('public')->assertExists($peminjaman->berkas);
    }

    public function test_destroy_deletes_the_data_and_its_file_and_unknown_id_returns_404()
    {
        $this->postJson('/peminjaman', $this->dataPeminjaman([
            'berkas' => UploadedFile::fake()->image('bukti.png'),
        ]));

        $peminjaman = Peminjaman::first();

        $this->deleteJson("/peminjaman/{$peminjaman->id}")->assertOk();

        Storage::disk('public')->assertMissing($peminjaman->berkas);
        $this->assertDatabaseMissing('peminjaman', ['id' => $peminjaman->id]);
        $this->deleteJson('/peminjaman/999')->assertNotFound();
    }
}
