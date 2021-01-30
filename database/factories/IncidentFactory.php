<?php

namespace Database\Factories;

use App\Models\Incident;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;
class IncidentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Incident::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {   
        $categories = [1,2,3];
        return [
            'incident_category_id' => $categories[array_rand($categories)],
            'location' => json_encode([
                "latitude" => $this->faker->latitude,
                "longitude" => $this->faker->longitude,
            ]),
            'title' => $this->faker->sentence,
            'comments' => $this->faker->paragraph,
            'incident_date' => Carbon::now()->format("Y-m-d\TH:i:sP"),
            'created_at' => Carbon::now()->format("Y-m-d\TH:i:sP"),
            'updated_at' => Carbon::now()->format("Y-m-d\TH:i:sP"),
        ];
    }
}
