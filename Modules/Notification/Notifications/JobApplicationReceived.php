<?php

namespace Modules\Notification\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Fired when a candidate applies for a job.
 * Recipient: Employer
 */
class JobApplicationReceived extends Notification implements ShouldQueue
{
    use Queueable;

    protected $applicant;
    protected $job;

    public function __construct($applicant, $job)
    {
        $this->applicant = $applicant;
        $this->job       = $job;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(__('New Job Application Received'))
            ->greeting(__('Hello') . ' ' . $notifiable->name . ',')
            ->line(__('You have received a new application for the job: ') . $this->job->title)
            ->line(__('Applicant Name: ') . $this->applicant->fullname)
            ->line(__('Applicant Email: ') . $this->applicant->email)
            ->action(__('View Applicants'), url(route('company.applicants.index')))
            ->line(__('Thank you for using our platform!'));
    }

    public function toArray($notifiable)
    {
        return [
            'title'   => __('New Application Received'),
            'message' => __('A candidate applied for') . ': ' . $this->job->title,
            'link'    => route('company.applicants.index'),
            'icon'    => 'fas fa-file-alt',
            'color'   => 'primary',
        ];
    }
}
