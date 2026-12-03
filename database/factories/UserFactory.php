<?php

namespace Database\Factories;

use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'firstname' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'role' => $this->faker->randomElement(['user', 'admin', 'superadmin']),
            'email_verified_at' => now(),
            'institution_name' => $this->faker->sentence(4),
            'institution_address' => $this->faker->sentence(6),
            'department_name' => $this->faker->sentence(5),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),
            'user_slug' => Str::uuid(),
        ];
    }
}
