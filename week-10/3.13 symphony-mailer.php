<?php

require __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

$name = 'Gio';
$firstName = explode(' ', $name)[0];

$text = <<<BODY
Hello $firstName,

Thank you for signing up!
BODY;

$html = <<<HTML
<h1 style="text-align: center; color: blue;">Welcome</h1>
Hello $firstName,<br />
Thank you for signing up!
HTML;

$email = (new Email())
    ->from('support@example.com')
    ->to('student@example.com')
    ->subject('Welcome!')
    ->text($text)
    ->html($html)
    ->attach('Welcome to the course!', 'welcome.txt', 'text/plain');

$dsn = 'smtp://127.0.0.1:1025';

$transport = Transport::fromDsn($dsn);

$mailer = new Mailer($transport);

$mailer->send($email);

echo 'Email sent to MailHog at http://localhost:8025' . PHP_EOL;
