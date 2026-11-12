<?php

namespace Modules\Notification\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Fired when an employer changes the status of an applicant.
 * Recipient: Candidate
 */
class ApplicationStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    protected $job;
    protected $status;
    protected $note;

    public function __construct($job, $status, $note = null)
    {
        $this->job    = $job;
        $this->status = $status;
        $this->note   = $note;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        $message = (new MailMessage)
            ->subject(__('Your Application Status Has Been Updated'))
            ->greeting(__('Hello') . ' ' . $notifiable->name . ',')
            ->line(__('Your application for ') . $this->job->title . __(' has been updated.'))
            ->line(__('Status: ') . ucfirst($this->status));

        if ($this->note) {
            $message->line(__('Note from employer: ') . $this->note);
        }

        return $message
            ->action(__('View Job'), url(route('job', $this->job->slug)))
            ->line(__('Thank you for using our platform!'));
    }

    public function toArray($notifiable)
    {
        return [
            'title'   => __('Application Status Updated'),
            'message' => __('Your application for') . ' "' . $this->job->title . '" ' . __('status') . ': ' . ucfirst($this->status),
            'link'    => route('job', $this->job->slug),
            'icon'    => 'fas fa-briefcase',
            'color'   => $this->getStatusColor(),
        ];
    }

    protected function getStatusColor()
    {
        return match (strtolower($this->status)) {
            'approved', 'accepted', 'hired' => 'success',
            'rejected', 'declined'           => 'danger',
            'shortlisted', 'interview'       => 'warning',
            default                          => 'info',
        };
    }
}
