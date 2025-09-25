<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $customerRole = Role::where('name', 'customer')->first();
        $adminRole = Role::where('name', 'admin')->first();

        User::factory()->create([
            'name' => 'Customer User',
            'email' => 'test@example.com',
            'role_id' => $customerRole->id,
            'password' => bcrypt('password'),
            'avatar' => 'https://i.pravatar.cc/300',
            'phone' => '123-456-7890',
            'address' => '123 Main St',
            'city' => 'Anytown',
            'state' => 'CA',
            'zip_code' => '12345',
            'description_state' => 'Active',
        ]);

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'role_id' => $adminRole->id,
            'password' => bcrypt('password'),
            'avatar' => 'https://i.pravatar.cc/300',
            'phone' => '987-654-3210',
            'address' => '456 Admin Rd',
            'city' => 'Admintown',
            'state' => 'NY',
            'zip_code' => '67890',
            'description_state' => 'Active',
        ]);

        \App\Models\Category::factory(10)->create();
        \App\Models\Products::factory(50)->create();
        User::factory(20)->create();
        \App\Models\Orders::factory(30)->create();
        \App\Models\OrderItems::factory(100)->create();
        \app\Models\Varian::factory(100)->create();
    }
}
