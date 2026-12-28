<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\Api\TicketController
 */
final class TicketControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $tickets = Ticket::factory()->count(3)->create();

        $response = $this->get(route('tickets.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\TicketController::class,
            'store',
            \App\Http\Requests\Api\TicketStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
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

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $ticket = Ticket::factory()->create();

        $response = $this->get(route('tickets.show', $ticket));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\TicketController::class,
            'update',
            \App\Http\Requests\Api\TicketUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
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

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($title, $ticket->title);
        $this->assertEquals($description, $ticket->description);
        $this->assertEquals($status, $ticket->status);
        $this->assertEquals($category->id, $ticket->category_id);
        $this->assertEquals($user->id, $ticket->user_id);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $ticket = Ticket::factory()->create();

        $response = $this->delete(route('tickets.destroy', $ticket));

        $response->assertNoContent();

        $this->assertModelMissing($ticket);
    }
}
