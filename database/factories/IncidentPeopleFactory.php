<?php

namespace Database\Factories;

use App\Models\IncidentPeople;
use App\Models\Incident;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;
class IncidentPeopleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = IncidentPeople::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {   
        $types = ['staff','witness'];
        return [
            'incident_id' => Incident::factory(),
            'name' => $this->faker->name,
            'type' => $types[array_rand($types)],
            'created_at' => \Carbon\Carbon::now()->format("Y-m-d\TH:i:sP"),
            'updated_at' => \Carbon\Carbon::now()->format("Y-m-d\TH:i:sP"),
        ];
    }
}
