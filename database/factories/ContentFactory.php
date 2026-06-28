<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Content>
 */
class ContentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uuid' => Str::uuid(),
            'leader_id' => \App\Models\LeadersProfile::factory(),
            'team_id' => null,
            'content_category_id' => \App\Models\ContentCategory::factory(),
            'platform' => 'tiktok',
            'title' => $this->faker->sentence(4),
            'short_description' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(),
            'hashtags' => json_encode(['#test']),
            'ai_generated' => false,
            'publish' => true,
            'status' => 'draft',
        ];
    }
}
