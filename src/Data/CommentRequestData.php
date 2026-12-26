<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\Platform;

abstract readonly class CommentRequestData
{
    use InteractsWithData;

    /** @var list<Platform> */
    protected const ACTION_PLATFORMS = [
        Platform::TikTok,
        Platform::Facebook,
        Platform::Instagram,
        Platform::YouTube,
        Platform::Threads,
        Platform::X,
    ];

    /**
     * @param  list<Platform>  $supportedPlatforms
     */
    protected static function commentPlatform(Platform $platform, array $supportedPlatforms, string $operation): string
    {
        if (! in_array($platform, $supportedPlatforms, true)) {
            throw new InvalidArgumentException("{$platform->value} is not supported for {$operation} comments.");
        }

        return $platform->value;
    }

    protected static function commentPlatformFrom(mixed $value): Platform
    {
        return $value === null ? Platform::Instagram : self::platformFrom($value, 'platform');
    }

    protected static function requireCommentValue(?string $value, string $field): void
    {
        if ($value === null || trim($value) === '') {
            throw new InvalidArgumentException("{$field} is required.");
        }
    }

    protected static function hasCommentValue(?string $value): bool
    {
        return $value !== null && trim($value) !== '';
    }

    /**
     * @param  list<?string>  $values
     */
    protected static function requireExactlyOneCommentTarget(array $values): void
    {
        $targets = array_filter($values, self::hasCommentValue(...));

        if (count($targets) !== 1) {
            throw new InvalidArgumentException('Exactly one of comment_id, post_id, or post_url is required.');
        }
    }
}
