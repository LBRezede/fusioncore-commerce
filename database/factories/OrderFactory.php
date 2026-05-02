<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'guest_email' => null,
            'guest_name' => null,
            'customer_document' => $this->faker->numerify('###########'),
            'customer_phone' => $this->faker->phoneNumber,
            'address_zip' => $this->faker->postcode,
            'address_street' => $this->faker->streetName,
            'address_number' => $this->faker->buildingNumber,
            'address_neighborhood' => $this->faker->citySuffix,
            'address_city' => $this->faker->city,
            'address_state' => $this->faker->stateAbbr,
            'status' => 'pending',
            'total' => $this->faker->randomFloat(2, 50, 2000),
            'payment_method' => 'credit_card',
            'payment_id' => $this->faker->uuid,
            'payment_status' => 'pending',
        ];
    }

    public function paid()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paid',
            'payment_status' => 'paid',
        ]);
    }

    public function shipped()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'shipped',
            'payment_status' => 'paid',
        ]);
    }

    public function delivered()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'delivered',
            'payment_status' => 'paid',
        ]);
    }

    public function cancelled()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'payment_status' => 'failed',
        ]);
    }
}
