<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Payment;
use App\Models\Products_images;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Truncate tables to avoid duplicates on re-seeding
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Role::truncate();
        User::truncate();
        \App\Models\Category::truncate();
        \App\Models\Products::truncate();
        \App\Models\Orders::truncate();
        \App\Models\OrderItems::truncate();
        \App\Models\Varian::truncate();
        Products_images::truncate();
        Payment::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->call(RoleSeeder::class);

        $customerRole = Role::where('name', 'customer')->first();
        $adminRole = Role::where('name', 'admin')->first();

        // Create 1 admin
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin User',
                'role_id' => $adminRole->id,
                'password' => bcrypt('password'),
                'avatar' => 'https://i.pravatar.cc/300',
            ]
        );

        // Create 3 specific customers (not fake)
        $customer1 = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Customer User',
                'role_id' => $customerRole->id,
                'password' => bcrypt('password'),
                'avatar' => 'https://i.pravatar.cc/301',
            ]
        );

        $customer2 = User::firstOrCreate(
            ['email' => 'customer2@example.com'],
            [
                'name' => 'John Doe',
                'role_id' => $customerRole->id,
                'password' => bcrypt('password'),
                'avatar' => 'https://i.pravatar.cc/302',
            ]
        );

        $customer3 = User::firstOrCreate(
            ['email' => 'customer3@example.com'],
            [
                'name' => 'Jane Smith',
                'role_id' => $customerRole->id,
                'password' => bcrypt('password'),
                'avatar' => 'https://i.pravatar.cc/303',
            ]
        );

        // Create 7 fake customers
        User::factory(7)->create();

        // Create addresses for the specific users
        \App\Models\Address::factory()->create([
            'user_id' => $customer1->id,
            'label' => 'Home',
            'recipient_name' => 'Customer User',
            'phone' => '123-456-7890',
            'address' => '123 Main St',
            'city' => 'Anytown',
            'state' => 'CA',
            'zip_code' => '12345',
            'is_default' => true,
        ]);

        \App\Models\Address::factory()->create([
            'user_id' => $adminUser->id,
            'label' => 'Office',
            'recipient_name' => 'Admin User',
            'phone' => '987-654-3210',
            'address' => '456 Admin Rd',
            'city' => 'Admintown',
            'state' => 'NY',
            'zip_code' => '67890',
            'is_default' => true,
        ]);

        \App\Models\Category::factory(4)->create();
        \App\Models\Address::factory(100)->create();
        \App\Models\Products::factory(100)->create();
        \App\Models\Orders::factory(100)->create();
        \App\Models\OrderItems::factory(100)->create();
        \App\Models\Varian::factory(100)->create();
        Products_images::factory(100)->create();
        Payment::factory(100)->create();
        \App\Models\Carts::factory(20)->create();
        \App\Models\CartItems::factory(100)->create();
    }
}
