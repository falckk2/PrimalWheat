<?php

namespace Database\Factories;

use App\Enums\ListingFormat;
use App\Enums\ListingStatus;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Listing> */
class ListingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'seller_id' => User::factory()->state([
                'role' => Role::Farmer,
                'farmer_approved_at' => now(),
            ]),
            'format' => ListingFormat::Fixed,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'grain_type' => 'olandsvete',
            'quantity_total' => 25,
            'quantity_available' => 25,
            'unit' => 'kg',
            'price_ore' => 4500, // 45 kr/kg for fixed, start price for auctions
            'buy_now_price_ore' => null,
            'min_increment_ore' => 500,
            'ends_at' => null,
            'status' => ListingStatus::Active,
        ];
    }

    public function auction(): static
    {
        return $this->state([
            'format' => ListingFormat::Auction,
            'price_ore' => 50000, // start price for the whole lot
            'ends_at' => now()->addDays(3),
        ]);
    }

    public function mixed(): static
    {
        return $this->state([
            'format' => ListingFormat::Mixed,
            'price_ore' => 50000,
            'buy_now_price_ore' => 120000,
            'ends_at' => now()->addDays(3),
        ]);
    }
}
