<!-- resources/views/emails/team-invitation.blade.php -->
<x-mail::message>
# Undangan Bergabung dengan Tim

Halo!

Anda diundang oleh **{{ $invitation->data['leader_name'] }}** untuk bergabung sebagai team member di SocialManager.

**Detail Invitation:**
- **Jobdesk:** {{ $invitation->data['jobdesk'] }}
- **Password Sementara:** {{ $invitation->data['readable_password'] }}
- **Expires:** {{ $expiresAt }}

<x-mail::button :url="$acceptUrl">
Terima Invitation
</x-mail::button>

Link akan expire dalam 7 hari. Jika Anda tidak merasa meminta invitation ini, abaikan email ini.

Salam,<br>
Tim SocialManager
</x-mail::message>