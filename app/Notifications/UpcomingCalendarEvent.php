<?php

namespace App\Notifications;

use App\CalendarEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UpcomingCalendarEvent extends Notification
{
    use Queueable;

    public CalendarEvent $calendarevent;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(CalendarEvent $calendarevent)
    {
        $this->calendarevent = $calendarevent;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage())
            ->subject('[' . $this->calendarevent->group->name . '] ' . trans('You have an upcoming event') .  ': ' . $this->calendarevent->name)
            ->line(trans('You have an upcoming event') .  ': ' . $this->calendarevent->name)
            ->line(trans('Starts on : ') . $this->calendarevent->start->format('d/m/Y H:i'))
            ->line(trans('Ends on : ') . $this->calendarevent->stop->format('d/m/Y H:i'))
            ->line(trans('Description : ') . strip_tags($this->calendarevent->body))
            ->action(trans('Show'), route('groups.calendarevents.show', [$this->calendarevent->group, $this->calendarevent]))
            ->line(trans('Thank you for using this application'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'calendarevent' => $this->calendarevent->toArray(),
        ];
    }
}
