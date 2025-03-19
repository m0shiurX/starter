<?php

declare(strict_types=1);

namespace Domain\Platform\User\DTO;

final class AdminData
{
    public function __construct(
        private string $email,
        private string $password,
        private string $name,
        private string $surname,
        private string $role
    ) {}
}
