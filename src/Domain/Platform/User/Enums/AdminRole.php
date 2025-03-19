<?php

declare(strict_types=1);

namespace Domain\Platform\User\Enums;

enum AdminRole: string
{
    case ADMIN = 'admin';
    case SUPPORT = 'support';
    case ENGINEER = 'engineer';

    public function label(): string
    {
        return match ($this) {
            self::ENGINEER => 'Engineer',
            self::ADMIN => 'Platform Admin',
            self::SUPPORT => 'Customer Support',
        };
    }
}
