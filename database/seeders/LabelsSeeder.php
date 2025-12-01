<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LabelsSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        DB::table('labels')->insert([
            [
                'id'            => 1,
                'name'          => 'bug',
                'color'         => '#E53E3E', // red
                'display_order' => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 2,
                'name'          => 'feature',
                'color'         => '#3182CE', // blue
                'display_order' => 2,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 3,
                'name'          => 'enhancement',
                'color'         => '#38A169', // green
                'display_order' => 3,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 4,
                'name'          => 'improvement',
                'color'         => '#D69E2E', // yellow
                'display_order' => 4,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 5,
                'name'          => 'documentation',
                'color'         => '#805AD5', // purple
                'display_order' => 5,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ]);
    }
}
