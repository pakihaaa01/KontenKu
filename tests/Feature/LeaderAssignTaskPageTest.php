<?php

use App\Models\Team;
use App\Models\User;
use App\Models\LeadersProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('leader can view assign task page and team is preselected when team_id passed', function () {
    $leader = User::factory()->create(['role' => 'leader']);
    $leaderProfile = LeadersProfile::factory()->create(['user_id' => $leader->id]);
    $team = Team::factory()->create(['leader_id' => $leaderProfile->id]);

    $response = $this->actingAs($leader)->get(route('leader.tasks.assign', ['team_id' => $team->id]));

    $response->assertStatus(200);
    $response->assertSee('Assign Task');
    // Ensure the option for the team is present and selected
    $response->assertSee('option value="' . $team->id . '" selected', false);
});
