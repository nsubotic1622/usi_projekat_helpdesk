<?php

namespace Tests\Unit;

use App\Models\Ticket;
use Tests\TestCase;

class PrelazStanjaTiketaTest extends TestCase
{
    public function test_novi_tiket_moze_da_bude_dodeljen(): void
    {
        $tiket = new Ticket();
        $tiket->status = 'new';

        $this->assertTrue($tiket->mozeDaPrelaziU('assigned'), 'Novi tiket treba da može da se dodeli.');
    }

    public function test_novi_tiket_ne_moze_direktno_da_bude_zatvoren(): void
    {
        $tiket = new Ticket();
        $tiket->status = 'new';

        $this->assertFalse($tiket->mozeDaPrelaziU('closed'), 'Novi tiket ne sme direktno u stanje closed.');
    }

    public function test_resen_tiket_moze_da_bude_zatvoren_ili_ponovo_otvoren(): void
    {
        $tiket = new Ticket();
        $tiket->status = 'resolved';

        $this->assertTrue($tiket->mozeDaPrelaziU('closed'), 'Rešen tiket treba da može da se zatvori.');
        $this->assertTrue($tiket->mozeDaPrelaziU('in_progress'), 'Rešen tiket treba da može ponovo da se otvori.');
    }

    public function test_zatvoren_tiket_nema_dozvoljenih_prelaza(): void
    {
        $tiket = new Ticket();
        $tiket->status = 'closed';

        foreach (['new', 'assigned', 'in_progress', 'resolved'] as $stanje) {
            $this->assertFalse($tiket->mozeDaPrelaziU($stanje), "Zatvoren tiket ne sme u stanje $stanje.");
        }
    }
}