<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/NotificationStatus.php';
require __DIR__ . '/NotificationChannelInterface.php';
require __DIR__ . '/EmailChannel.php';

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;

class NotificationService
{
    public function __construct(private NotificationChannelInterface $channel)
    {
    }

    public function send(string $to, string $subject, string $body): NotificationStatus
    {
        try {
            $this->channel->send($to, $subject, $body);
            return NotificationStatus::Sent;
        } catch (Throwable $error) {
            return NotificationStatus::Failed;
        }
    }
}

$transport = Transport::fromDsn('smtp://127.0.0.1:1025');
$mailer = new Mailer($transport);
$channel = new EmailChannel($mailer);
$service = new NotificationService($channel);

$status = $service->send(
    'student@example.com',
    'Welcome!',
    "Hello Gio,\n\nThank you for signing up!"
);

echo 'Notification status: ' . $status->value . PHP_EOL;
