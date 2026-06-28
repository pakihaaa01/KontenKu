<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\LeadersProfile;
use App\Models\Team;
use App\Models\Content;
use App\Models\Task;

class LeaderAssignTaskTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function leader_can_assign_task_with_content_and_past_due_becomes_missed()
    {
        $leaderUser = User::factory()->create(['role' => 'leader']);
        $leaderProfile = LeadersProfile::factory()->create(['user_id' => $leaderUser->id]);

        $teamUser = User::factory()->create(['role' => 'team']);
        $team = Team::factory()->create(['leader_id' => $leaderProfile->id, 'user_id' => $teamUser->id]);

        $content = Content::factory()->create(['leader_id' => $leaderProfile->id, 'team_id' => $team->id]);

        $this->actingAs($leaderUser);

        $response = $this->post(route('leader.tasks.store'), [
            'team_id' => $team->id,
            'content_id' => $content->id,
            'description' => 'Test task terkait konten',
            'due_date' => now()->subDays(2)->toDateString(), // past
            'status' => 'To Do',
        ]);

        $response->assertRedirect(route('leader.teams'));

        $this->assertDatabaseHas('tasks', [
            'team_id' => $team->id,
            'content_id' => $content->id,
            'description' => 'Test task terkait konten',
            'status' => 'Missed',
        ]);
    }
}
