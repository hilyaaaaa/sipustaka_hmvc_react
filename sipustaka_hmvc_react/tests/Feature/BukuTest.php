<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Modules\Buku\Models\Buku;
use Tests\TestCase;

class BukuTest extends TestCase
{
    use RefreshDatabase;

    private function dataBuku(array $overrides = []): array
    {
        return [
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'penerbit' => 'Bentang Pustaka',
            'tahun_terbit' => 2005,
            'stok' => 5,
            ...$overrides,
        ];
    }

    public function test_user_can_view_the_book_list_but_not_the_admin_pages()
    {
        Buku::factory()->count(3)->create();

        $this->actingAs(User::factory()->create());

        $this->get('/buku')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Buku::index', false)->has('buku.data', 3));

        $this->get('/buku/create')->assertForbidden();
        $this->post('/buku', $this->dataBuku())->assertForbidden();
    }

    public function test_user_cannot_update_or_delete_a_book()
    {
        $buku = Buku::factory()->create();

        $this->actingAs(User::factory()->create());

        $this->put("/buku/{$buku->id}", $this->dataBuku())->assertForbidden();
        $this->delete("/buku/{$buku->id}")->assertForbidden();

        $this->assertDatabaseHas('buku', ['id' => $buku->id]);
    }

    public function test_book_list_is_paginated_and_searchable()
    {
        Buku::factory()->count(12)->create();
        Buku::factory()->create(['judul' => 'Judul Khusus Pencarian']);

        $this->actingAs(User::factory()->create());

        $this->get('/buku')->assertInertia(fn (Assert $page) => $page->has('buku.data', 10)->where('buku.total', 13));
        $this->get('/buku?search=Pencarian')->assertInertia(fn (Assert $page) => $page->has('buku.data', 1));
    }

    public function test_admin_can_create_a_book()
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/buku', $this->dataBuku())
            ->assertRedirect('/buku')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('buku', ['judul' => 'Laskar Pelangi', 'stok' => 5]);
    }

    public function test_create_book_fails_validation_when_the_form_is_empty()
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/buku', [])
            ->assertSessionHasErrors(['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok']);
    }

    public function test_admin_can_update_and_delete_a_book()
    {
        $buku = Buku::factory()->create();

        $this->actingAs(User::factory()->admin()->create());

        $this->put("/buku/{$buku->id}", $this->dataBuku(['judul' => 'Judul Baru']))
            ->assertRedirect('/buku')
            ->assertSessionHas('success');

        $this->assertSame('Judul Baru', $buku->fresh()->judul);

        $this->delete("/buku/{$buku->id}")->assertRedirect('/buku');

        $this->assertDatabaseMissing('buku', ['id' => $buku->id]);
    }
}
