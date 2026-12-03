<?php

namespace Database\Factories;

use App\Models\Image;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    protected $model = Image::class;

    public function definition(): array
    {
        return [
            'panel_id' => $this->faker->randomDigit(),
            'mime_type' => 'image/jpeg',
            'original_filename' => $this->faker->regexify('[A-Za-z0-9]{20}') . '.jpg',
            'filename' => $this->faker->regexify('[A-Za-z0-9]{20}') . '.jpg',
            'preview_filename' => $this->faker->regexify('[A-Za-z0-9]{20}') . '.jpg',
            'file_size' => $this->faker->numberBetween(1000, 50000),
            'is_archived' => 0,
        ];
    }
}
