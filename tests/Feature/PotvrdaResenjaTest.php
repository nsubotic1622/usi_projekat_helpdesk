<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PotvrdaResenjaTest extends TestCase
{
    use RefreshDatabase;

    public function test_zaposleni_moze_da_potvrdi_resenje_svog_tiketa(): void
    {
        $zaposleni = User::factory()->create(['role' => 'employee']);
        $tiket = Ticket::factory()->create(['status' => 'resolved', 'user_id' => $zaposleni->id]);

        $odgovor = $this->actingAs($zaposleni)->post(route('tickets.potvrdi', $tiket));

        $odgovor->assertRedirect(route('tickets.show', $tiket));
        $this->assertEquals('closed', $tiket->fresh()->status);
    }

    public function test_zaposleni_moze_da_vrati_tiket_tehnicaru(): void
    {
        $zaposleni = User::factory()->create(['role' => 'employee']);
        $tiket = Ticket::factory()->create([
            'status' => 'resolved',
            'user_id' => $zaposleni->id,
            'resolved_at' => now(),
        ]);

        $this->actingAs($zaposleni)->post(route('tickets.vrati', $tiket));

        $tiket->refresh();
        $this->assertEquals('in_progress', $tiket->status);
        $this->assertNull($tiket->resolved_at);
    }

    public function test_drugi_zaposleni_ne_moze_da_potvrdi_tudj_tiket(): void
    {
        $vlasnik = User::factory()->create(['role' => 'employee']);
        $drugi = User::factory()->create(['role' => 'employee']);
        $tiket = Ticket::factory()->create(['status' => 'resolved', 'user_id' => $vlasnik->id]);

        $odgovor = $this->actingAs($drugi)->post(route('tickets.potvrdi', $tiket));

        $odgovor->assertStatus(403);
        $this->assertEquals('resolved', $tiket->fresh()->status);
    }

    public function test_tiket_koji_nije_resen_ne_moze_da_se_potvrdi(): void
    {
        $zaposleni = User::factory()->create(['role' => 'employee']);
        $tiket = Ticket::factory()->create(['status' => 'in_progress', 'user_id' => $zaposleni->id]);

        $odgovor = $this->actingAs($zaposleni)->post(route('tickets.potvrdi', $tiket));

        $odgovor->assertStatus(422);
        $this->assertEquals('in_progress', $tiket->fresh()->status);
    }
}
