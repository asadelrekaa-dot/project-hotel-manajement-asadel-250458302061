<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class HotelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(), // atau ->name()
            'address' => $this->faker->address(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->email(),
            'stars' => 4,
            'check_in_time' => $this->faker->date('Y-m-d H:i:s'),
            'check_out_time' => $this->faker->date('Y-m-d H:i:s'),
        ];
    }
}
