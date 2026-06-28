<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use App\Mail\TeamInvitationMail;
use App\Models\User;
use App\Models\TeamInvitation;

class TeamInvitationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function leader_can_send_team_invitation_and_it_is_recorded_and_emailed()
    {
        Mail::fake();

        $leader = User::factory()->create(["role" => "leader"]);

        $this->actingAs($leader)
            ->postJson(route('leader.teams.invite'), [
                'email' => 'newmember@example.com',
                'jobdesk' => 'Content Creator',
                'readable_password' => 'secret123'
            ])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        // DB record
        $this->assertDatabaseHas('team_invitations', [
            'email' => 'newmember@example.com',
            'leader_id' => $leader->leadersProfile->id ?? 1 // leadersProfile may be auto-created
        ]);

        // Email sent
        Mail::assertSent(TeamInvitationMail::class, function ($mail) {
            return $mail->hasTo('newmember@example.com');
        });
    }
}
