<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use \App\Models\Incident;
use \App\Models\IncidentPeople;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        //\App\Models\User::factory(10)->create();
     	$this->call(IncidentCategorySeeder::class);

     	Incident::factory()
     	->has(IncidentPeople::factory()->count(5))
     	->count(10)
     	->create();

    }
}
