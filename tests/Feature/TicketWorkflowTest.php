<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_open_and_reply_to_a_ticket(): void
    {
        $customer = $this->makeUser('customer', 'customer@example.test');

        $response = $this->actingAs($customer)->post(route('tickets.store'), [
            'subject' => 'Cannot update my profile',
            'category' => 'account',
            'message' => 'The save button returns an error when I update my profile.',
        ]);

        $ticket = Ticket::firstOrFail();
        $response->assertRedirect(route('tickets.show', $ticket));
        $this->assertDatabaseHas('ticket_messages', ['ticket_id' => $ticket->id, 'user_id' => $customer->id]);

        $this->actingAs($customer)->post(route('tickets.reply', $ticket), ['message' => 'I have tried again in a different browser.'])
            ->assertRedirect();
        $this->assertDatabaseCount('ticket_messages', 2);
    }

    public function test_customer_cannot_view_another_customers_ticket(): void
    {
        $owner = $this->makeUser('customer', 'owner@example.test');
        $other = $this->makeUser('customer', 'other@example.test');
        $ticket = Ticket::create([
            'customer_id' => $owner->id,
            'subject' => 'Private account question',
            'category' => 'account',
            'status' => 'open',
            'priority' => 'normal',
        ]);

        $this->actingAs($other)->get(route('tickets.show', $ticket))->assertNotFound();
    }

    public function test_agent_can_manage_ticket_and_add_internal_note_hidden_from_customer(): void
    {
        $customer = $this->makeUser('customer', 'customer@example.test');
        $agent = $this->makeUser('agent', 'agent@example.test');
        $ticket = Ticket::create([
            'customer_id' => $customer->id,
            'subject' => 'Billing question',
            'category' => 'billing',
            'status' => 'open',
            'priority' => 'normal',
        ]);

        $this->actingAs($agent)->patch(route('tickets.update', $ticket), [
            'status' => 'in_progress',
            'priority' => 'high',
            'assigned_to' => $agent->id,
        ])->assertRedirect();

        $this->actingAs($agent)->post(route('tickets.reply', $ticket), [
            'message' => 'Internal: check the latest payment event before replying.',
            'is_internal' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'priority' => 'high', 'assigned_to' => $agent->id]);
        $this->assertDatabaseHas('ticket_messages', ['ticket_id' => $ticket->id, 'is_internal' => true]);
        $this->actingAs($customer)->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertDontSee('check the latest payment event');
    }

    private function makeUser(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst($role).' User',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
        ]);
    }
}
