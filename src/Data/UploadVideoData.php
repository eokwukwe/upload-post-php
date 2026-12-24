<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\FacebookMediaType;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Support\Media;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class UploadVideoData
{
    use InteractsWithData;

    public function __construct(
        public string|object $video,
        public CommonUploadData $common,
        public PlatformOptions $options = new PlatformOptions,
        public ?string $idempotency_key = null,
    ) {
        Media::from($this->video)->validate('video');

        $platforms = self::platformsToValues($this->common->platform);
        $title = trim($this->common->title ?? '');

        if (in_array(Platform::YouTube->value, $platforms, true) && $title === '') {
            throw new InvalidArgumentException('title is required for YouTube video uploads.');
        }

        $this->options->validateForVideo($this->common->platform);
        $supportsThumbnail = array_intersect($platforms, ['youtube', 'linkedin', 'x']) !== [];
        if ($common->thumbnail !== null) {
            if (! $supportsThumbnail) {
                throw new InvalidArgumentException('thumbnail requires YouTube, LinkedIn or X.');
            }
            Media::from($common->thumbnail)->validate('thumbnail');
        }
        if ($common->thumbnail_url !== null && ! $supportsThumbnail && $options->facebook?->facebook_media_type !== FacebookMediaType::Video) {
            throw new InvalidArgumentException('thumbnail_url requires YouTube, LinkedIn, X or Facebook VIDEO.');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            video: self::mediaInputFrom($data['video'] ?? null),
            common: self::commonFrom($data),
            options: self::optionsFrom($data),
            idempotency_key: self::requestString($data['idempotency_key'] ?? null, 'idempotency_key'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'video' => $this->video,
            'common' => $this->common->toArray(),
            'options' => $this->options->toArray(),
            'idempotency_key' => $this->idempotency_key,
        ]);
    }

    public function toMultipart(): MultipartPayload
    {
        $payload = new MultipartPayload;
        $payload->media('video', Media::from($this->video));
        $this->common->addForVideoTo($payload);
        $payload->field('thumbnail_url', $this->common->thumbnail_url);
        if ($this->common->thumbnail !== null) {
            $payload->media('thumbnail', Media::from($this->common->thumbnail));
        }
        $this->options->addForVideo($payload, $this->common->platform);

        return $payload;
    }
}
