<?php

namespace App\Enums;

enum Role: string
{
    case ADMIN = 'admin';
    case AGENT = 'agent';

    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Administrateur',
            self::AGENT => 'Agent commercial',
        };
    }
}