<?php

namespace App\Mail;

use App\Models\TeamInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TeamInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $invitation;

    public function __construct(TeamInvitation $invitation)
    {
        $this->invitation = $invitation;
    }

    public function build()
    {
        $acceptUrl = route('invitation.show', $this->invitation->token);
        
        return $this->subject('Undangan Bergabung dengan Tim - SocialManager')
                   ->markdown('emails.team-invitation')
                   ->with([
                       'invitation' => $this->invitation,
                       'acceptUrl' => $acceptUrl,
                       'expiresAt' => $this->invitation->expires_at->format('d F Y H:i'),
                   ]);
    }
}