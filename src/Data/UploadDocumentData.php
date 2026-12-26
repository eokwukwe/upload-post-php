<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use DateTimeInterface;
use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Support\Media;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class UploadDocumentData
{
    use InteractsWithData;

    /** @param list<Platform> $platform */
    public function __construct(
        public string|object $document,
        public string $user,
        public string $title,
        public array $platform,
        public ?string $description = null,
        public PlatformOptions $options = new PlatformOptions,
        public ?string $first_comment = null,
        public DateTimeInterface|string|null $scheduled_date = null,
        public ?string $timezone = null,
    ) {
        Media::from($this->document)->validate('document');

        if (trim($this->user) === '') {
            throw new InvalidArgumentException('user is required.');
        }

        if (trim($this->title) === '') {
            throw new InvalidArgumentException('title is required.');
        }

        self::validateScheduledDate($this->scheduled_date);
        self::requirePlatforms($platform, 'platform');
        if ($platform !== [Platform::LinkedIn]) {
            throw new InvalidArgumentException('Document platforms must include LinkedIn only.');
        }
        $options->validateDestinations($platform);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            document: self::mediaInputFrom($data['document'] ?? null),
            user: self::requestString($data['user'] ?? null, 'user') ?? '',
            title: self::requestString($data['title'] ?? null, 'title') ?? '',
            platform: self::platformListFrom($data['platform'] ?? [], 'platform'),
            description: self::requestString($data['description'] ?? null, 'description'),
            options: self::optionsFrom($data),
            first_comment: self::requestString($data['first_comment'] ?? null, 'first_comment'),
            scheduled_date: self::dateFrom($data['scheduled_date'] ?? null),
            timezone: self::requestString($data['timezone'] ?? null, 'timezone'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'document' => $this->document,
            'user' => $this->user,
            'title' => $this->title,
            'platform' => self::platformsToValues($this->platform),
            'description' => $this->description,
            'first_comment' => $this->first_comment,
            'scheduled_date' => self::date($this->scheduled_date),
            'timezone' => $this->timezone,
            'options' => $this->options->toArray(),
        ]);
    }

    public function toMultipart(): MultipartPayload
    {
        $payload = new MultipartPayload;
        $payload->media('document', Media::from($this->document))
            ->field('user', $this->user)
            ->field('title', $this->title)
            ->field('platform[]', self::platformsToValues($this->platform))
            ->field('description', $this->description)
            ->field('first_comment', $this->first_comment)
            ->field('scheduled_date', self::date($this->scheduled_date))
            ->field('timezone', $this->timezone);

        $this->options->addForDocument($payload);

        return $payload;
    }
}
