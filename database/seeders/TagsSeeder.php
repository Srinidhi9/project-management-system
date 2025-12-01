<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TagsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('tags')->insert([
            [
                'name'          => 'Important',
                'color'         => '#805AD5',
                'display_order' => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Urgent',
                'color'         => '#E53E3E',
                'display_order' => 2,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ]);
    }
}
