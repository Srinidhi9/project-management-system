<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PrioritiesSeeder extends Seeder
{
    public function run()
    {

        $now = Carbon::now();
        DB::table('priorities')->insert([
            [
                'id'            => 1,
                'name'          => 'Low',
                'color'         => '#38A169', // green
                'display_order' => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 2,
                'name'          => 'Medium',
                'color'         => '#3182CE', // blue 
                'display_order' => 2,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 3,
                'name'          => 'High',
                'color'         => '#D69E2E', // yellow
                'display_order' => 3,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 4,
                'name'          => 'Critical',
                'color'         => '#E53E3E', // red
                'display_order' => 4,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ]);
    }
}
