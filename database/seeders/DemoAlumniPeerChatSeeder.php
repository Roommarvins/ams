<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
use App\Services\ConversationService;
use Illuminate\Database\Seeder;

class DemoAlumniPeerChatSeeder extends Seeder
{
    public function run(): void
    {
        $jane = User::where('email', 'alumni@htu.edu.gh')->first();
        $kwame = User::where('email', 'kwame@htu.edu.gh')->first();

        if (! $jane || ! $kwame) {
            $this->command?->warn('Jane or Kwame alumni user not found — run DatabaseSeeder first.');

            return;
        }

        $conversation = app(ConversationService::class)->findOrCreateAlumniPeerConversation($jane, $kwame);

        if (Message::where('conversation_id', $conversation->id)->exists()) {
            return;
        }

        $messages = [
            ['user_id' => $jane->id, 'body' => 'Hi Kwame! Great to connect with another HTU alumnus on the network.'],
            ['user_id' => $kwame->id, 'body' => 'Hello Jane! Likewise — always good to meet fellow graduates. How have things been since HTU?'],
            ['user_id' => $jane->id, 'body' => 'Busy but rewarding. I have been mentoring a student through AMS as well. Have you tried the alumni network page yet?'],
            ['user_id' => $kwame->id, 'body' => 'Just started exploring it. The suggested connections based on department and year are a nice touch.'],
        ];

        foreach ($messages as $index => $message) {
            Message::create([
                'conversation_id' => $conversation->id,
                'user_id' => $message['user_id'],
                'body' => $message['body'],
                'created_at' => now()->subHours(count($messages) - $index),
                'updated_at' => now()->subHours(count($messages) - $index),
            ]);
        }
    }
}
