<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tour = Tour::factory()->create();
        $numberOfPeople = $this->faker->numberBetween(1, 5);
        return [
            'user_id' => User::factory(),
            'tour_id' => $tour->id,
            'number_of_people' => $numberOfPeople,
            'total_price' => $tour->price * $numberOfPeople,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }
    //

}
