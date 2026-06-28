<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\TeamInvitation;
use App\Models\LeadersProfile;
use App\Models\Team;
use Illuminate\Support\Str;

class AcceptInvitationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function accepting_an_invitation_creates_team_user_and_updates_invitation()
    {
        // Create a leader and leaders profile
        $leader = User::factory()->create(["role" => "leader"]);
        $leaderProfile = LeadersProfile::create(['user_id' => $leader->id]);

        // Create an invitation
        $invitation = TeamInvitation::create([
            'leader_id' => $leaderProfile->id,
            'email' => 'newteam@example.com',
            'token' => Str::random(64),
            'data' => [
                'jobdesk' => 'Tester',
                'readable_password' => 'tempPass123',
                'leader_name' => $leader->name,
            ],
            'expires_at' => now()->addDays(7),
            'status' => 'pending'
        ]);

        // Submit accept form
        $response = $this->post(route('invitation.accept', $invitation->token), [
            'name' => 'New Team Member',
            '_token' => csrf_token(),
        ]);

        \Illuminate\Support\Facades\Log::info('AcceptInvitationTest: response', ['status' => $response->getStatusCode(), 'location' => $response->headers->get('location')]);

        // Some middleware may redirect differently in tests; assert we got a 302 and then verify side-effects
        $response->assertStatus(302);

        // User created
        $user = User::where('email', 'newteam@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('team', $user->role);

        // Team record created
        $team = Team::where('user_id', $user->id)->first();
        $this->assertNotNull($team);
        $this->assertEquals($invitation->leader_id, $team->leader_id);
        $this->assertEquals($invitation->data['jobdesk'], $team->jobdesk);

        // Invitation updated
        $invitation->refresh();
        $this->assertEquals('accepted', $invitation->status);
        $this->assertEquals($user->id, $invitation->data['user_id']);
        $this->assertEquals($team->id, $invitation->data['team_id']);

        // Authenticated as new user
        $this->assertAuthenticatedAs($user);
    }
}
