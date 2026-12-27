<?php

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class EmailChannel implements NotificationChannelInterface
{
    public function __construct(private MailerInterface $mailer)
    {
    }

    public function send(string $to, string $subject, string $body): void
    {
        $email = (new Email())
            ->from('support@example.com')
            ->to($to)
            ->subject($subject)
            ->text($body);

        $this->mailer->send($email);
    }
}
