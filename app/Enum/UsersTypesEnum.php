<?php

namespace App\Enum;

enum UsersTypesEnum
{
    const MANAGER="manager";
    const USER="user";

    public static function getTypes(): array
    {
        return [
            self::MANAGER=>__(self::MANAGER),
            self::USER=>__(self::USER),
        ];
    }
}
