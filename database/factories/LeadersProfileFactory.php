<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeadersProfile>
 */
class LeadersProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'niche_id' => null,
            'tiktok_username' => 'tt_' . $this->faker->userName(),
            'instagram_username' => 'ig_' . $this->faker->userName(),
        ];
    }
}
