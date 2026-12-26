<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Analytics;

use Softgeng\UploadPost\Data\ResponseData;

/** Profile actions totalled over the window. Null means the platform reported nothing, unlike 0. */
final readonly class ProfileActionsData extends ResponseData
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        array $raw,
        public ?int $bio_link_clicks = null,
        public ?int $address_clicks = null,
        public ?int $app_download_clicks = null,
        public ?int $email_clicks = null,
        public ?int $phone_number_clicks = null,
        public ?int $lead_submissions = null,
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            self::intOrNull($raw['bio_link_clicks'] ?? null),
            self::intOrNull($raw['address_clicks'] ?? null),
            self::intOrNull($raw['app_download_clicks'] ?? null),
            self::intOrNull($raw['email_clicks'] ?? null),
            self::intOrNull($raw['phone_number_clicks'] ?? null),
            self::intOrNull($raw['lead_submissions'] ?? null),
        );
    }
}
