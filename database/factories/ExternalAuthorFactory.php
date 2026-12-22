<?php

namespace Database\Factories;

use App\Models\ExternalAuthor;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExternalAuthor>
 */
class ExternalAuthorFactory extends Factory
{
    protected $model = ExternalAuthor::class;

    public function definition(): array
    {
        return [
            'firstname' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'institution_name' => $this->faker->sentence(4),
            'department_name' => $this->faker->sentence(6),
            'orcid' => $this->faker->regexify(User::ORCID_REGEX),
        ];
    }
}
