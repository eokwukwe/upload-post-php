<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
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
        $this->options->validate($this->common->platform);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $data = self::withoutBlankInput($data);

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
        $this->common->addTo($payload);
        $this->options->addTo($payload);

        return $payload;
    }
}
