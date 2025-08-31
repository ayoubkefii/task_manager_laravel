<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create regular users
        $users = User::factory(5)->create([
            'role' => 'user'
        ]);

        // Create tasks
        Task::factory(20)->create([
            'assigned_to' => $users->random()->id,
            'created_by' => $users->random()->id,
        ]);

        // Create some tasks assigned to admin
        Task::factory(5)->create([
            'assigned_to' => $admin->id,
            'created_by' => $users->random()->id,
        ]);

        $this->command->info('Demo data seeded successfully!');
        $this->command->info('Admin credentials: admin@example.com / password');
        $this->command->info('Regular user credentials: any email from the seeded users / password');
    }
}
