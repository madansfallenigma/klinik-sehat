<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Qris = 'QRIS';
    case TransferBank = 'Transfer Bank';
    case Midtrans = 'Midtrans';

    public function label(): string
    {
        return $this->value;
    }
}
