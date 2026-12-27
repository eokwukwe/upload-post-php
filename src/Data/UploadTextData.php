<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class UploadTextData
{
    use InteractsWithData;

    public function __construct(
        public CommonUploadData $common,
        public ?string $link_url = null,
        public PlatformOptions $options = new PlatformOptions,
        public ?string $idempotency_key = null,
    ) {
        $unsupportedPlatforms = array_intersect(self::platformsToValues($this->common->platform), [
            Platform::TikTok->value,
            Platform::Instagram->value,
            Platform::YouTube->value,
        ]);

        if ($unsupportedPlatforms !== []) {
            throw new InvalidArgumentException($unsupportedPlatforms[array_key_first($unsupportedPlatforms)].' is not supported for text uploads.');
        }

        $this->options->validate($this->common->platform);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $data = self::withoutBlankInput($data);

        return new self(
            common: self::commonFrom($data),
            link_url: self::requestString($data['link_url'] ?? null, 'link_url'),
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
            'common' => $this->common->toArray(),
            'link_url' => $this->link_url,
            'options' => $this->options->toArray(),
            'idempotency_key' => $this->idempotency_key,
        ]);
    }

    public function toMultipart(): MultipartPayload
    {
        $payload = new MultipartPayload;
        $this->common->addTo($payload);
        $payload->field('link_url', $this->link_url);
        $this->options->addTo($payload);

        return $payload;
    }
}
