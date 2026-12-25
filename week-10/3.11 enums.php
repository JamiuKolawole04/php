<?php

enum InvoiceStatus: int
{
    case Pending = 0;
    case Paid = 1;
    case Void = 2;
    case Failed = 3;

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending payment',
            self::Paid => 'Paid',
            self::Void => 'Voided',
            self::Failed => 'Declined',
        };
    }
}

$status = InvoiceStatus::Paid;

echo $status->name . ' = ' . $status->label() . PHP_EOL;

$found = InvoiceStatus::tryFrom(2);

if ($found) {
    echo 'Status 2 is ' . $found->label() . PHP_EOL;
}

$missing = InvoiceStatus::tryFrom(99);

if ($missing === null) {
    echo 'Status 99 does not exist' . PHP_EOL;
}

foreach (InvoiceStatus::cases() as $case) {
    echo $case->value . ' - ' . $case->label() . PHP_EOL;
}
