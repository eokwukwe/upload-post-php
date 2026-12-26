<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Support;

final class Iso8601
{
    public static function isDate(string $value): bool
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}(?:[Tt ]\d{2}:\d{2}(?::\d{2}(?:\.\d+)?)?(?:[Zz]|[+-]\d{2}:?\d{2})?)?$/D', $value) === 1;
    }

    public static function isDay(string $value): bool
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value) === 1;
    }
}
