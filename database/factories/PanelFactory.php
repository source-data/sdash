<?php

namespace Database\Factories;

use App\Models\Panel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Panel>
 */
class PanelFactory extends Factory
{
    protected $model = Panel::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'caption' => $this->faker->paragraph(5),
            'user_id' => $this->faker->numberBetween(2, 3),
            'version' => 0,
            'type' => $this->faker->word(),
            'subtype' => $this->faker->word(),
            'clicks' => $this->faker->randomDigit(),
            'downloads' => $this->faker->randomDigit(),
        ];
    }
}
