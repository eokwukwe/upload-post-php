<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\Platform;

abstract readonly class CommentRequestData
{
    use InteractsWithData;

    protected static function commentPlatformFrom(mixed $value): Platform
    {
        return $value === null ? throw new InvalidArgumentException('platform is required.') : self::platformFrom($value, 'platform');
    }

    protected static function requireCommentValue(string $value, string $field): void
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException("{$field} is required.");
        }
    }
}
