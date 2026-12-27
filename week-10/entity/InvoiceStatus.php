<?php

namespace App\Entity;

enum InvoiceStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
}
