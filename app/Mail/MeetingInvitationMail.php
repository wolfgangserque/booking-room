<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class MeetingInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Booking $booking;
    public ?string $zoomLink;
    public ?User $recipient;

    public function __construct(Booking $booking, ?string $zoomLink = null, ?User $recipient = null)
    {
        $this->booking = $booking;
        $this->zoomLink = $zoomLink;
        $this->recipient = $recipient;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Meeting Invitation: ' . $this->booking->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.meeting-invitation',
        );
    }

    public function attachments(): array
    {
        return [];
    }

    /**
     * Send invitation emails to all participants, including the organizer-provided
     * Zoom link when one was set. Safe to call on any booking regardless of status.
     */
    public static function sendToParticipants(Booking $booking): void
    {
        $booking->loadMissing(['room.media', 'media', 'participants.user', 'organizer']);

        $zoomLink = $booking->zoom_link;

        foreach ($booking->participants as $participant) {
            $user = $participant->user;
            if ($user && $user->email) {
                try {
                    Mail::to($user->email)->send(new self($booking, $zoomLink, $user));
                } catch (\Exception $e) {
                    // fail silently — don't break the flow if mail fails
                }
            }
        }
    }
}
