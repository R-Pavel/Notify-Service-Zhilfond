<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Src\Domain\Notification\Models\Notification;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory()->count(5)->create();

        foreach ($users as $user) {
            Notification::factory()->count(3)->pending()->email()->for($user)->create();
            Notification::factory()->count(2)->pending()->telegram()->for($user)->create();
            Notification::factory()->count(2)->sent()->for($user)->create();
            Notification::factory()->count(1)->failed()->for($user)->create();
        }
    }
}
