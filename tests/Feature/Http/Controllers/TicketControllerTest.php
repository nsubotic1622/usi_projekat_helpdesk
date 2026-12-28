<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\TicketController
 */
final class TicketControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $tickets = Ticket::factory()->count(3)->create();

        $response = $this->get(route('tickets.index'));

        $response->assertOk();
        $response->assertViewIs('ticket.index');
        $response->assertViewHas('tickets', $tickets);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('tickets.create'));

        $response->assertOk();
        $response->assertViewIs('ticket.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\TicketController::class,
            'store',
            \App\Http\Requests\TicketStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $title = fake()->sentence(4);
        $description = fake()->text();
        $status = fake()->randomElement(/** enum_attributes **/);
        $category = Category::factory()->create();
        $user = User::factory()->create();

        $response = $this->post(route('tickets.store'), [
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'category_id' => $category->id,
            'user_id' => $user->id,
        ]);

        $tickets = Ticket::query()
            ->where('title', $title)
            ->where('description', $description)
            ->where('status', $status)
            ->where('category_id', $category->id)
            ->where('user_id', $user->id)
            ->get();
        $this->assertCount(1, $tickets);
        $ticket = $tickets->first();

        $response->assertRedirect(route('tickets.index'));
        $response->assertSessionHas('ticket.id', $ticket->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $ticket = Ticket::factory()->create();

        $response = $this->get(route('tickets.show', $ticket));

        $response->assertOk();
        $response->assertViewIs('ticket.show');
        $response->assertViewHas('ticket', $ticket);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $ticket = Ticket::factory()->create();

        $response = $this->get(route('tickets.edit', $ticket));

        $response->assertOk();
        $response->assertViewIs('ticket.edit');
        $response->assertViewHas('ticket', $ticket);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\TicketController::class,
            'update',
            \App\Http\Requests\TicketUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $ticket = Ticket::factory()->create();
        $title = fake()->sentence(4);
        $description = fake()->text();
        $status = fake()->randomElement(/** enum_attributes **/);
        $category = Category::factory()->create();
        $user = User::factory()->create();

        $response = $this->put(route('tickets.update', $ticket), [
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'category_id' => $category->id,
            'user_id' => $user->id,
        ]);

        $ticket->refresh();

        $response->assertRedirect(route('tickets.index'));
        $response->assertSessionHas('ticket.id', $ticket->id);

        $this->assertEquals($title, $ticket->title);
        $this->assertEquals($description, $ticket->description);
        $this->assertEquals($status, $ticket->status);
        $this->assertEquals($category->id, $ticket->category_id);
        $this->assertEquals($user->id, $ticket->user_id);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $ticket = Ticket::factory()->create();

        $response = $this->delete(route('tickets.destroy', $ticket));

        $response->assertRedirect(route('tickets.index'));

        $this->assertModelMissing($ticket);
    }
}
