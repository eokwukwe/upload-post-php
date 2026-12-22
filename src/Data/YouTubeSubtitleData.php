<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Support\Media;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class YouTubeSubtitleData
{
    use InteractsWithData;

    public function __construct(
        public string $language,
        public string|object|null $file = null,
        public ?string $name = null,
        public ?string $url = null,
    ) {
        if (trim($this->language) === '') {
            throw new InvalidArgumentException('language is required for YouTube subtitles.');
        }

        if (($file === null) === ($url === null)) {
            throw new InvalidArgumentException('Provide exactly one YouTube subtitle file or url.');
        }
        if ($url !== null && (! self::mediaIsUrl($url) || ! filter_var($url, FILTER_VALIDATE_URL))) {
            throw new InvalidArgumentException('YouTube subtitle url must be an HTTP(S) URL.');
        }
        if (is_string($this->file) && trim($this->file) === '') {
            throw new InvalidArgumentException('file is required for YouTube subtitles.');
        }

        if (self::mediaIsUrl($this->file)) {
            throw new InvalidArgumentException('YouTube subtitle files must be uploaded files or local file paths.');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);
        foreach (['language', 'name', 'url'] as $field) {
            if (isset($data[$field]) && ! is_string($data[$field])) {
                throw new InvalidArgumentException("YouTube subtitle {$field} must be a string.");
            }
        }
        if (isset($data['file']) && self::mediaInputOrNull($data['file']) === null) {
            throw new InvalidArgumentException('Invalid YouTube subtitle file.');
        }

        return new self(
            language: self::stringOrNull($data['language'] ?? null) ?? '',
            file: self::mediaInputOrNull($data['file'] ?? null),
            name: $data['name'] ?? null,
            url: self::stringOrNull($data['url'] ?? null),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'language' => $this->language,
            'file' => $this->file,
            'name' => $this->name,
            'url' => $this->url,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function addTo(MultipartPayload $payload, int $index): void
    {
        $payload->field("youtube_subtitle_language_{$index}", $this->language)
            ->field("youtube_subtitle_name_{$index}", $this->name, allowEmpty: true);

        if ($this->file === null) {
            $payload->field("youtube_subtitle_url_{$index}", $this->url);

            return;
        }

        $payload->media(
            "youtube_subtitle_file_{$index}",
            $this->file instanceof Media ? $this->file : Media::from($this->file)
        );
    }
}
