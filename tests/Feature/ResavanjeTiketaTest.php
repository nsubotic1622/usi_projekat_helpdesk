<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResavanjeTiketaTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_moze_da_dodeli_tiket_tehnicaru(): void
    {
        $administrator = User::factory()->create(['role' => 'admin']);
        $tehnicar = User::factory()->create(['role' => 'technician']);
        $tiket = Ticket::factory()->create(['status' => 'new', 'technician_id' => null]);

        $odgovor = $this->actingAs($administrator)
            ->post(route('tickets.dodeli', $tiket), ['technician_id' => $tehnicar->id]);

        $odgovor->assertRedirect(route('tickets.show', $tiket));
        $tiket->refresh();
        $this->assertEquals('assigned', $tiket->status);
        $this->assertEquals($tehnicar->id, $tiket->technician_id);
    }

    public function test_zaposleni_ne_moze_da_dodeli_tiket(): void
    {
        $zaposleni = User::factory()->create(['role' => 'employee']);
        $tehnicar = User::factory()->create(['role' => 'technician']);
        $tiket = Ticket::factory()->create(['status' => 'new', 'technician_id' => null]);

        $odgovor = $this->actingAs($zaposleni)
            ->post(route('tickets.dodeli', $tiket), ['technician_id' => $tehnicar->id]);

        $odgovor->assertStatus(403);
        $this->assertEquals('new', $tiket->fresh()->status);
    }

    public function test_tehnicar_moze_da_zapocne_i_resi_tiket(): void
    {
        $tehnicar = User::factory()->create(['role' => 'technician']);
        $tiket = Ticket::factory()->create(['status' => 'assigned', 'technician_id' => $tehnicar->id]);

        $this->actingAs($tehnicar)->post(route('tickets.zapocni', $tiket));
        $this->assertEquals('in_progress', $tiket->fresh()->status);

        $this->actingAs($tehnicar)->post(route('tickets.resi', $tiket));
        $tiket->refresh();
        $this->assertEquals('resolved', $tiket->status);
        $this->assertNotNull($tiket->resolved_at);
    }

    public function test_tiket_se_ne_moze_resiti_pre_nego_sto_je_zapocet(): void
    {
        $tehnicar = User::factory()->create(['role' => 'technician']);
        $tiket = Ticket::factory()->create(['status' => 'assigned', 'technician_id' => $tehnicar->id]);

        $odgovor = $this->actingAs($tehnicar)->post(route('tickets.resi', $tiket));

        $odgovor->assertStatus(422);
        $this->assertEquals('assigned', $tiket->fresh()->status);
    }
}
