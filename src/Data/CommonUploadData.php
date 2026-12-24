<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use DateTimeInterface;
use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class CommonUploadData
{
    use InteractsWithData;

    /**
     * Common Upload-Post API fields.
     *
     * @param  list<Platform|string>  $platform
     */
    public function __construct(
        public string $user,
        public array $platform,
        public ?string $title = null,
        public ?string $description = null,
        public ?string $first_comment = null,
        public DateTimeInterface|string|null $scheduled_date = null,
        public ?string $timezone = null,
        public ?bool $add_to_queue = null,
        public ?int $max_posts_per_slot = null,
        public ?bool $async_upload = null,
        public ?string $request_id = null,
        public ?string $external_id = null,
        public ?bool $is_ai_generated = null,
        public ?bool $paid_partnership = null,
        public string|object|null $thumbnail = null,
        public ?string $thumbnail_url = null,
    ) {
        if (trim($this->user) === '') {
            throw new InvalidArgumentException('user is required.');
        }

        if ($this->platform === []) {
            throw new InvalidArgumentException('At least one platform is required.');
        }

        self::validateScheduledDate($this->scheduled_date, $this->timezone);

        foreach (self::platformsToValues($this->platform) as $platform) {
            if ($platform === '') {
                throw new InvalidArgumentException('Platform values cannot be blank.');
            }

            if (Platform::tryFrom($platform) === null) {
                throw new InvalidArgumentException("Unsupported upload platform: {$platform}.");
            }
        }

        if ($this->add_to_queue === true && $this->hasScheduledDate()) {
            throw new InvalidArgumentException('scheduled_date cannot be used with add_to_queue.');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            user: self::requestString($data['user'] ?? null, 'user') ?? '',
            platform: self::platformListFrom($data['platform'] ?? []),
            title: self::requestString($data['title'] ?? null, 'title'),
            description: self::requestString($data['description'] ?? null, 'description'),
            first_comment: self::requestString($data['first_comment'] ?? null, 'first_comment'),
            scheduled_date: self::dateFrom($data['scheduled_date'] ?? null),
            timezone: self::requestString($data['timezone'] ?? null, 'timezone'),
            add_to_queue: self::requestBool($data['add_to_queue'] ?? null, 'add_to_queue'),
            max_posts_per_slot: self::requestInt($data['max_posts_per_slot'] ?? null, 'max_posts_per_slot'),
            async_upload: self::requestBool($data['async_upload'] ?? null, 'async_upload'),
            request_id: self::requestString($data['request_id'] ?? null, 'request_id'),
            external_id: self::requestString($data['external_id'] ?? null, 'external_id'),
            is_ai_generated: self::requestBool($data['is_ai_generated'] ?? null, 'is_ai_generated'),
            paid_partnership: self::requestBool($data['paid_partnership'] ?? null, 'paid_partnership'),
            thumbnail: isset($data['thumbnail']) ? self::mediaInputFrom($data['thumbnail']) : null,
            thumbnail_url: self::requestString($data['thumbnail_url'] ?? null, 'thumbnail_url'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'user' => $this->user,
            'platform' => self::platformsToValues($this->platform),
            'title' => $this->title,
            'description' => $this->description,
            'first_comment' => $this->first_comment,
            'scheduled_date' => self::date($this->scheduled_date),
            'timezone' => $this->timezone,
            'add_to_queue' => $this->add_to_queue,
            'max_posts_per_slot' => $this->max_posts_per_slot,
            'async_upload' => $this->async_upload,
            'request_id' => $this->request_id,
            'external_id' => $this->external_id,
            'is_ai_generated' => $this->is_ai_generated,
            'paid_partnership' => $this->paid_partnership,
            'thumbnail' => $this->thumbnail,
            'thumbnail_url' => $this->thumbnail_url,
        ]);
    }

    public function addForVideoTo(MultipartPayload $payload): MultipartPayload
    {
        $this->addBaseTo($payload, [
            Platform::Instagram,
            Platform::Facebook,
            Platform::Threads,
            Platform::X,
            Platform::YouTube,
            Platform::LinkedIn,
            Platform::TikTok,
        ]);

        $payload->field('is_ai_generated', $this->is_ai_generated);

        return $payload;
    }

    public function addForPhotosTo(MultipartPayload $payload): MultipartPayload
    {
        $this->addBaseTo($payload, [
            Platform::Instagram,
            Platform::Facebook,
            Platform::Threads,
            Platform::X,
            Platform::LinkedIn,
            Platform::TikTok,
        ]);

        $payload->field('is_ai_generated', $this->is_ai_generated);

        return $payload;
    }

    public function addForTextTo(MultipartPayload $payload): MultipartPayload
    {
        $this->addBaseTo($payload, [
            Platform::Facebook,
            Platform::Threads,
            Platform::X,
            Platform::LinkedIn,
        ]);

        if ($this->hasPlatform(Platform::Threads)) {
            $payload->field('is_ai_generated', $this->is_ai_generated);
        }

        return $payload;
    }

    /**
     * @param  list<Platform>  $firstCommentPlatforms
     */
    private function addBaseTo(MultipartPayload $payload, array $firstCommentPlatforms): void
    {
        $payload
            ->field('user', $this->user)
            ->field('title', $this->title)
            ->field('platform[]', self::platformsToValues($this->platform))
            ->field('scheduled_date', self::date($this->scheduled_date))
            ->field('timezone', $this->timezone)
            ->field('add_to_queue', $this->add_to_queue)
            ->field('max_posts_per_slot', $this->max_posts_per_slot)
            ->field('async_upload', $this->async_upload)
            ->field('request_id', $this->request_id)
            ->field('external_id', $this->external_id)
            ->field('paid_partnership', $this->paid_partnership)
            ->field('description', $this->description);

        if ($this->hasAnyPlatform($firstCommentPlatforms)) {
            $payload->field('first_comment', $this->first_comment);
        }
    }

    private function hasPlatform(Platform $platform): bool
    {
        return in_array($platform->value, self::platformsToValues($this->platform), true);
    }

    /**
     * @param  list<Platform>  $platforms
     */
    private function hasAnyPlatform(array $platforms): bool
    {
        foreach ($platforms as $platform) {
            if ($this->hasPlatform($platform)) {
                return true;
            }
        }

        return false;
    }

    private function hasScheduledDate(): bool
    {
        return $this->scheduled_date instanceof DateTimeInterface
            || (is_string($this->scheduled_date) && trim($this->scheduled_date) !== '');
    }
}
