<?php

interface NotificationChannelInterface
{
    public function send(string $to, string $subject, string $body): void;
}
