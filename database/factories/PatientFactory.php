<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Str;


class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'patient_code' => Str::upper(Str::random(4)), // Generate a random unique code
            'full_name' => $this->faker->name(),
            'age' => $this->faker->numberBetween(1, 100),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'phone_number' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'status' => $this->faker->randomElement(['new', 'pending', 'approved', 'rejected']),
            'files' => json_encode([
                ['filename' => $this->faker->unique()->word() . '.jpg', 'uploaded_at' => $this->faker->date(), 'uploader' => $this->faker->name()],
                ['filename' => $this->faker->unique()->word() . '.jpg', 'uploaded_at' => $this->faker->date(), 'uploader' => $this->faker->name()],
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
