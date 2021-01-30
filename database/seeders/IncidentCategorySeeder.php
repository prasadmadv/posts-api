<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;
use App\Models\IncidentCategory;


class IncidentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $items = [
            [
                'category_id' => 1,
                'title' => 'Security',
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Health & Safety',
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ],
            [
                'category_id' => 3,
                'title' => 'Loss Prevention',
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ],
        ];
        DB::table('incident_categories')->delete();
        DB::table('incident_categories')->insert($items);
    }
}
