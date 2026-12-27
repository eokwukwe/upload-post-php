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
use Softgeng\UploadPost\Support\Media;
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
        $data = self::input($data);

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

    /** @param list<Platform> $platforms */
    public function validate(array $platforms): void
    {
        $selected = self::platformsToValues($platforms);
        foreach (get_object_vars($this) as $key => $options) {
            if ($options !== null && ! in_array($key, $selected, true)) {
                throw new InvalidArgumentException("Options supplied for unselected platform: {$key}.");
            }
        }
        // Instagram and Facebook use the same cover keys, which are sent once: different values cannot both be sent.
        $covers = [
            'cover_url' => [self::coverFile($this->instagram?->cover_url), self::coverFile($this->facebook?->cover_url)],
            'cover_image' => [self::coverFile($this->instagram?->cover_image), self::coverFile($this->facebook?->cover_image)],
        ];
        foreach ($covers as $key => [$instagram, $facebook]) {
            if ($instagram !== null && $facebook !== null && $instagram !== $facebook) {
                throw new InvalidArgumentException("{$key} must be the same for Instagram and Facebook.");
            }
        }
    }

    /**
     * Upload DTOs call validate() first, so options only exist for selected platforms.
     */
    public function addTo(MultipartPayload $payload): MultipartPayload
    {
        $this->tiktok?->addTo($payload);
        $this->instagram?->addTo($payload);
        $this->youtube?->addTo($payload);
        $this->linkedin?->addTo($payload);
        $this->facebook?->addTo($payload);
        // Facebook shares Instagram's cover keys; send each key once.
        if (self::isBlank($this->instagram?->cover_url)) {
            $payload->field('cover_url', $this->facebook?->cover_url);
        }
        if (self::isBlank($this->instagram?->cover_image)) {
            $payload->media('cover_image', $this->facebook?->cover_image);
        }
        $this->x?->addTo($payload);
        $this->threads?->addTo($payload);

        return $payload;
    }

    /** The same file passed as different objects or paths compares equal; blank counts as unset. */
    private static function coverFile(string|object|null $cover): string|object|null
    {
        if (self::isBlank($cover)) {
            return null;
        }
        $value = $cover instanceof Media ? $cover->value : $cover;
        $path = is_object($value) && method_exists($value, 'getRealPath') ? $value->getRealPath() : (is_string($value) ? realpath($value) : false);

        return is_string($path) ? $path : $value;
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
