<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\Platform;

final readonly class AnalyticsQueryData
{
    use InteractsWithData;

    /**
     * @param  list<Platform>  $platforms
     */
    public function __construct(
        public array $platforms,
        public ?string $page_id = null,
        public ?int $days = null,
        public ?string $page_urn = null,
    ) {
        self::requirePlatforms($this->platforms, 'platforms');

        if ($this->platforms === []) {
            throw new InvalidArgumentException('At least one analytics platform is required.');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $data = self::input($data);

        return new self(
            platforms: self::platformListFrom($data['platforms'] ?? [], 'platforms'),
            page_id: self::requestString($data['page_id'] ?? null, 'page_id'),
            days: self::requestInt($data['days'] ?? null, 'days'),
            page_urn: self::requestString($data['page_urn'] ?? null, 'page_urn'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'platforms' => self::platformsToValues($this->platforms),
            'page_id' => $this->page_id,
            'days' => $this->days,
            'page_urn' => $this->page_urn,
        ]);
    }

    /**
     * @return array<string,string>
     */
    public function toQuery(): array
    {
        return array_filter([
            'platforms' => implode(',', self::platformsToValues($this->platforms)),
            'page_id' => $this->page_id,
            'days' => $this->days === null ? null : (string) $this->days,
            'page_urn' => $this->page_urn,
        ], static fn (?string $v): bool => $v !== null && trim($v) !== '');
    }
}
