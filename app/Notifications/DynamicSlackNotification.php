<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;

class DynamicSlackNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $channel,
        public array $payload,
    ) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['slack-api'];
    }

    public function toSlackApi($notifiable)
    {
        $token = config('services.slack.bot_token');

        Http::withToken($token)->post('https://slack.com/api/chat.postMessage', [
            'channel' => $this->channel,
            'text' => $this->payload['text'],

            'blocks' => [
                [
                    'type' => 'header',
                    'text' => [
                        'type' => 'plain_text',
                        'text' => ':bust_in_silhouette: New User Registered',
                        'emoji' => true,
                    ],
                ],
                [
                    'type' => 'section',
                    'fields' => [
                        [
                            'type' => 'mrkdwn',
                            'text' => "*Name:*\n" . $this->payload['name'],
                        ],
                        [
                            'type' => 'mrkdwn',
                            'text' => "*Email:*\n" . $this->payload['email'],
                        ],
                        [
                            'type' => 'mrkdwn',
                            'text' => "*Registered At:*\n" . now()->format('Y-m-d H:i:s'),
                        ],
                    ],
                ],
            ],
        ]);

    }
}
