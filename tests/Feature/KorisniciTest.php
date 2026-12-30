<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KorisniciTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_vidi_listu_korisnika(): void
    {
        $administrator = User::factory()->create(['role' => 'admin']);

        $odgovor = $this->actingAs($administrator)->get(route('users.index'));

        $odgovor->assertStatus(200);
    }

    public function test_zaposleni_ne_moze_da_vidi_listu_korisnika(): void
    {
        $zaposleni = User::factory()->create(['role' => 'employee']);

        $odgovor = $this->actingAs($zaposleni)->get(route('users.index'));

        $odgovor->assertStatus(403);
    }

    public function test_administrator_moze_da_napravi_korisnika(): void
    {
        $administrator = User::factory()->create(['role' => 'admin']);

        $odgovor = $this->actingAs($administrator)->post(route('users.store'), [
            'name' => 'Novi Tehnicar',
            'email' => 'novi@test.com',
            'password' => 'lozinka123',
            'role' => 'technician',
        ]);

        $odgovor->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => 'novi@test.com', 'role' => 'technician']);
    }

    public function test_korisnik_sa_komentarom_ne_moze_da_se_obrise(): void
    {
        $administrator = User::factory()->create(['role' => 'admin']);
        $komentar = Comment::factory()->create();

        $odgovor = $this->actingAs($administrator)->delete(route('users.destroy', $komentar->user_id));

        $odgovor->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['id' => $komentar->user_id]);
    }
}
