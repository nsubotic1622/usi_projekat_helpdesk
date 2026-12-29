<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategorijeTest extends TestCase
{
    use RefreshDatabase;

    public function test_lista_kategorija_se_prikazuje(): void
    {
        $korisnik = User::factory()->create();
        Category::factory()->count(3)->create();

        $odgovor = $this->actingAs($korisnik)->get('/categories');

        $odgovor->assertOk();
    }

    public function test_nepostojeca_kategorija_vraca_404(): void
    {
        $korisnik = User::factory()->create();

        $odgovor = $this->actingAs($korisnik)->get('/categories/999999');

        $odgovor->assertNotFound();
    }
}
