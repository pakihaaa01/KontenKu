<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'leader_id' => \App\Models\LeadersProfile::factory(),
            'user_id' => \App\Models\User::factory(),
            'jobdesk' => $this->faker->jobTitle(),
            'readable_password' => 'password',
        ];
    }
}
