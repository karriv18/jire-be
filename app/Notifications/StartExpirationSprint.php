<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Sprint;
use Carbon\Carbon;

class StartExpirationSprint extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public $project_id;
    public $sprint_id;
    public $date;

    public function __construct(Sprint $sprint)
    {
        //
        $this->project_id = $sprint->project_id;
        $this->sprint_id = $sprint->id;
        $this->date = $sprint->expiration_date;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable)
    {
        $today = Carbon::today();

        $date = Carbon::parse($this->date);

        return [
            'message' => 'Sprint has been expired today ' . $today . ' ' . $date,
            'sprint_id' => $this->sprint_id,
        ];
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
