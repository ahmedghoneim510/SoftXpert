<?php

namespace App\Enum;

enum TaskStatusEnum
{
    const PENDING="pending";
    const COMPLETED="completed";
    const CANCELED="canceled";

    public static function getTypes(): array
    {
        return [
            self::PENDING=>__(self::PENDING),
            self::COMPLETED=>__(self::COMPLETED),
            self::CANCELED=>__(self::CANCELED),
        ];
    }
    public static function getValues(): array
    {
        return [
            self::PENDING,
            self::COMPLETED,
            self::CANCELED,
        ];
    }
}
