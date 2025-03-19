<?php

declare(strict_types=1);

namespace Domain\Platform\User\Enums;

enum UserType: string
{
    case Platform = 'platform';
    case Regular = 'regular';
}
