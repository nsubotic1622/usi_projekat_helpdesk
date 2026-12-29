<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrijavaKvaraTest extends TestCase
{
    use RefreshDatabase;

    public function test_zaposleni_moze_da_prijavi_kvar(): void
    {
        $zaposleni = User::factory()->create(['role' => 'employee']);
        $kategorija = Category::factory()->create();

        $odgovor = $this->actingAs($zaposleni)->post('/tickets', [
            'title' => 'Ne radi štampač',
            'description' => 'Štampač na drugom spratu ne štampa.',
            'category_id' => $kategorija->id,
        ]);

        $odgovor->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'title' => 'Ne radi štampač',
            'status' => 'new',
            'user_id' => $zaposleni->id,
        ]);
    }

    public function test_prijava_bez_naslova_se_odbija(): void
    {
        $zaposleni = User::factory()->create();

        $odgovor = $this->actingAs($zaposleni)->post('/tickets', ['description' => 'Opis']);

        $odgovor->assertSessionHasErrors('title');
    }

    public function test_api_vraca_listu_tiketa(): void
    {
        $odgovor = $this->get('/api/tickets');

        $odgovor->assertOk();
    }

    public function test_api_vraca_404_za_nepostojeci_tiket(): void
    {
        $this->get('/api/tickets/999999')->assertNotFound();
    }
}
