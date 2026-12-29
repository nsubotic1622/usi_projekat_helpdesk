<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employee = User::where('role', 'employee')->first();
        $technician = User::where('role', 'technician')->first();
        $categoryIds = Category::pluck('id');

        Ticket::factory()->count(10)->create([
            'user_id' => $employee->id,
            'technician_id' => $technician->id,
            'category_id' => fn () => $categoryIds->random(),
        ]);
    }
}
