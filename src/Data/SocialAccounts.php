<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use IteratorAggregate;
use Softgeng\UploadPost\Data\Concerns\HasPlatformEntries;

/** @implements IteratorAggregate<string, SocialAccountData> */
final readonly class SocialAccounts implements IteratorAggregate
{
    use HasPlatformEntries;

    private const string ENTRY = SocialAccountData::class;

    public function __construct(
        public ?SocialAccountData $tiktok = null,
        public ?SocialAccountData $instagram = null,
        public ?SocialAccountData $youtube = null,
        public ?SocialAccountData $linkedin = null,
        public ?SocialAccountData $facebook = null,
        public ?SocialAccountData $threads = null,
        public ?SocialAccountData $x = null,
    ) {}
}
