<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Ticket;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $agent = User::updateOrCreate(['email' => 'agent@example.test'], [
            'name' => 'Taylor Reed',
            'password' => Hash::make(env('DEMO_PASSWORD', 'password')),
            'role' => 'agent',
        ]);

        $customer = User::updateOrCreate(['email' => 'customer@example.test'], [
            'name' => 'Jamie Parker',
            'password' => Hash::make(env('DEMO_PASSWORD', 'password')),
            'role' => 'customer',
        ]);

        foreach ([
            ['subject' => 'Unable to update my billing details', 'category' => 'billing', 'status' => 'in_progress', 'priority' => 'high', 'message' => 'I am trying to change the card on my account, but the save button keeps loading. I have tried two browsers.'],
            ['subject' => 'Where can I find the project export?', 'category' => 'product', 'status' => 'waiting', 'priority' => 'normal', 'message' => 'I need to download a copy of my workspace. Could you point me to the export option?'],
            ['subject' => 'Two-factor code is not arriving', 'category' => 'account', 'status' => 'open', 'priority' => 'urgent', 'message' => 'I am locked out because the verification code is not reaching my email address.'],
        ] as $item) {
            $ticket = Ticket::firstOrCreate(
                ['customer_id' => $customer->id, 'subject' => $item['subject']],
                ['category' => $item['category'], 'status' => $item['status'], 'priority' => $item['priority'], 'assigned_to' => $agent->id],
            );

            if ($ticket->messages()->doesntExist()) {
                $ticket->messages()->create([
                    'user_id' => $customer->id,
                    'body' => $item['message'],
                ]);
            }
        }
    }
}
