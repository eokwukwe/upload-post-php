<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Data\Platforms\FacebookOptions;
use Softgeng\UploadPost\Data\Platforms\InstagramOptions;
use Softgeng\UploadPost\Data\Platforms\LinkedInOptions;
use Softgeng\UploadPost\Data\Platforms\ThreadsOptions;
use Softgeng\UploadPost\Data\Platforms\TikTokOptions;
use Softgeng\UploadPost\Data\Platforms\XOptions;
use Softgeng\UploadPost\Data\Platforms\YouTubeOptions;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\UploadType;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class PlatformOptions
{
    use InteractsWithData;

    public function __construct(
        public ?TikTokOptions $tiktok = null,
        public ?InstagramOptions $instagram = null,
        public ?YouTubeOptions $youtube = null,
        public ?LinkedInOptions $linkedin = null,
        public ?FacebookOptions $facebook = null,
        public ?XOptions $x = null,
        public ?ThreadsOptions $threads = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            tiktok: self::readOptions($data, 'tiktok', TikTokOptions::fromArray(...)),
            instagram: self::readOptions($data, 'instagram', InstagramOptions::fromArray(...)),
            youtube: self::readOptions($data, 'youtube', YouTubeOptions::fromArray(...)),
            linkedin: self::readOptions($data, 'linkedin', LinkedInOptions::fromArray(...)),
            facebook: self::readOptions($data, 'facebook', FacebookOptions::fromArray(...)),
            x: self::readOptions($data, 'x', XOptions::fromArray(...)),
            threads: self::readOptions($data, 'threads', ThreadsOptions::fromArray(...)),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $groups = [];
        foreach (get_object_vars($this) as $key => $options) {
            if ($options !== null) {
                $groups[$key] = $options->toArray();
            }
        }

        return $groups;
    }

    /** @param list<Platform|string> $platforms */
    public function validateDestinations(array $platforms): void
    {
        $selected = self::platformsToValues($platforms);
        foreach (get_object_vars($this) as $key => $options) {
            if ($options !== null && ! in_array($key, $selected, true)) {
                throw new InvalidArgumentException("Options supplied for unselected platform: {$key}.");
            }
        }
    }

    /**
     * @param  list<Platform|string>  $platforms
     */
    public function validateForVideo(array $platforms): void
    {
        $this->validateDestinations($platforms);
        $this->youtube?->validateForVideo();
        $this->instagram?->validateForVideo();
        $this->tiktok?->validateForVideo();
        $this->linkedin?->validateForVideo();
        $this->facebook?->validateForVideo();
        $this->x?->validateForMedia('video');
        $this->threads?->validate();
    }

    /** @param list<Platform|string> $platforms */
    public function validateForPhotos(array $platforms, int $photoCount = 1): void
    {
        $this->validateDestinations($platforms);
        $this->instagram?->validateForPhotos($photoCount);
        $this->facebook?->validateForPhotos();
        $this->tiktok?->validateLocation();
        $this->x?->validateForMedia('photo');
        $this->threads?->validate();
    }

    /** @param list<Platform|string> $platforms */
    public function validateForText(array $platforms, ?string $link_url = null): void
    {
        $this->validateDestinations($platforms);
        $this->x?->validateForText();
        $this->linkedin?->validateForText($link_url);
        $this->facebook?->validateForText($link_url);
        $this->threads?->validate();
        $this->threads?->validateForText();
    }

    // Upload DTOs call validateDestinations() first, so options only exist for selected platforms.
    public function addForVideo(MultipartPayload $payload): MultipartPayload
    {
        $this->tiktok?->addTo($payload, UploadType::Video);
        $this->instagram?->addTo($payload, UploadType::Video);
        $this->youtube?->addTo($payload);
        $this->linkedin?->addTo($payload, UploadType::Video);
        $this->facebook?->addTo($payload, UploadType::Video);
        $this->x?->addTo($payload, UploadType::Video);
        $this->threads?->addTo($payload, UploadType::Video);

        return $payload;
    }

    /** @param list<mixed> $photos */
    public function addForPhotos(MultipartPayload $payload, array $photos = []): MultipartPayload
    {
        $this->tiktok?->addTo($payload, UploadType::Photos);
        $this->instagram?->addTo($payload, UploadType::Photos, $photos);
        $this->linkedin?->addTo($payload, UploadType::Photos);
        $this->facebook?->addTo($payload, UploadType::Photos);
        $this->x?->addTo($payload, UploadType::Photos);
        $this->threads?->addTo($payload, UploadType::Photos);

        return $payload;
    }

    /**
     * @param  list<Platform|string>  $platforms
     */
    public function addForText(
        MultipartPayload $payload,
        array $platforms,
        ?string $link_url = null
    ): MultipartPayload {
        // LinkedIn needs its link fields even without LinkedIn options.
        if (in_array(Platform::LinkedIn->value, self::platformsToValues($platforms), true)) {
            ($this->linkedin ?? new LinkedInOptions)->addTo($payload, UploadType::Text, $link_url);
        }
        $this->facebook?->addTo($payload, UploadType::Text);
        $this->x?->addTo($payload, UploadType::Text);
        $this->threads?->addTo($payload, UploadType::Text);

        return $payload;
    }

    public function addForDocument(MultipartPayload $payload): MultipartPayload
    {
        $this->linkedin?->addTo($payload, UploadType::Document);

        return $payload;
    }

    /**
     * @template T of TikTokOptions|InstagramOptions|YouTubeOptions|LinkedInOptions|FacebookOptions|XOptions|ThreadsOptions
     *
     * @param  array<string,mixed>  $data
     * @param  callable(array<string, mixed>): T  $factory
     * @return T|null
     */
    private static function readOptions(array $data, string $key, callable $factory): ?object
    {
        if (! isset($data[$key])) {
            return null;
        }
        $input = $data[$key];
        if (! is_array($input)) {
            throw new InvalidArgumentException("Invalid {$key} options.");
        }

        return $factory($input);
    }
}
