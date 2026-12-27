<?php

require __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

enum EmailStatus: int
{
    case Queue = 0;
    case Sent = 1;
    case Failed = 2;

    public function label(): string
    {
        return match ($this) {
            self::Queue => 'Queued',
            self::Sent => 'Sent',
            self::Failed => 'Failed',
        };
    }
}

$queueFile = __DIR__ . '/email-queue.json';

function loadQueue(string $file): array
{
    if (!file_exists($file)) {
        return [];
    }

    return json_decode(file_get_contents($file), true) ?? [];
}

function saveQueue(string $file, array $emails): void
{
    file_put_contents($file, json_encode($emails, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL);
}

function queueEmail(string $file): void
{
    $emails = loadQueue($file);

    $emails[] = [
        'id' => count($emails) + 1,
        'from' => 'support@example.com',
        'to' => 'student@example.com',
        'subject' => 'Welcome!',
        'text' => "Hello Gio,\n\nThank you for signing up!",
        'html' => "<h1 style=\"text-align: center; color: blue;\">Welcome</h1>\nHello Gio,<br />\nThank you for signing up!",
        'status' => EmailStatus::Queue->value,
        'created_at' => date('Y-m-d H:i:s'),
        'sent_at' => null,
    ];

    saveQueue($file, $emails);

    echo 'Email queued.' . PHP_EOL;
}

function sendQueuedEmails(string $file): void
{
    $emails = loadQueue($file);
    $transport = Transport::fromDsn('smtp://127.0.0.1:1025');
    $mailer = new Mailer($transport);
    $sentCount = 0;

    foreach ($emails as $index => $emailData) {
        if ($emailData['status'] !== EmailStatus::Queue->value) {
            continue;
        }

        $email = (new Email())
            ->from($emailData['from'])
            ->to($emailData['to'])
            ->subject($emailData['subject'])
            ->text($emailData['text'])
            ->html($emailData['html']);

        $mailer->send($email);

        $emails[$index]['status'] = EmailStatus::Sent->value;
        $emails[$index]['sent_at'] = date('Y-m-d H:i:s');
        $sentCount++;

        echo 'Sent email #' . $emailData['id'] . ' to ' . $emailData['to'] . PHP_EOL;
    }

    saveQueue($file, $emails);

    if ($sentCount === 0) {
        echo 'No queued emails to send.' . PHP_EOL;
    }
}

function watchQueue(string $file, int $seconds): void
{
    echo 'Watching email queue every ' . $seconds . ' seconds. Press Ctrl+C to stop.' . PHP_EOL;

    while (true) {
        sendQueuedEmails($file);
        sleep($seconds);
    }
}

$command = $argv[1] ?? 'help';

if ($command === 'queue') {
    queueEmail($queueFile);
} elseif ($command === 'send') {
    sendQueuedEmails($queueFile);
} elseif ($command === 'watch') {
    watchQueue($queueFile, 5);
} else {
    echo 'Usage:' . PHP_EOL;
    echo '  php "3.14 email-schedules.php" queue' . PHP_EOL;
    echo '  php "3.14 email-schedules.php" send' . PHP_EOL;
    echo '  php "3.14 email-schedules.php" watch' . PHP_EOL;
    echo PHP_EOL;
    echo 'Cron example (every 2 minutes):' . PHP_EOL;
    echo '  */2 * * * * php "3.14 email-schedules.php" send' . PHP_EOL;
}
