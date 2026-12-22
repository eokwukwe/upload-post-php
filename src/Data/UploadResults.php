<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use IteratorAggregate;
use Traversable;

/** @implements IteratorAggregate<int|string, PlatformUploadResult> */
final readonly class UploadResults implements IteratorAggregate
{
    public ?PlatformUploadResult $tiktok;

    public ?PlatformUploadResult $instagram;

    public ?PlatformUploadResult $youtube;

    public ?PlatformUploadResult $linkedin;

    public ?PlatformUploadResult $facebook;

    public ?PlatformUploadResult $threads;

    public ?PlatformUploadResult $x;

    /** @var array<int|string, PlatformUploadResult> */
    private array $entries;

    public function __construct(PlatformUploadResult ...$results)
    {
        $entries = [];
        foreach ($results as $result) {
            $platform = $result->platform;
            if ($platform === null || isset($entries[$platform])) {
                $entries[] = $result;
            } else {
                $entries[$platform] = $result;
            }
        }

        $this->entries = $entries;
        $this->tiktok = $entries['tiktok'] ?? null;
        $this->instagram = $entries['instagram'] ?? null;
        $this->youtube = $entries['youtube'] ?? null;
        $this->linkedin = $entries['linkedin'] ?? null;
        $this->facebook = $entries['facebook'] ?? null;
        $this->threads = $entries['threads'] ?? null;
        $this->x = $entries['x'] ?? null;
    }

    /** @param array<array-key, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        $results = [];
        foreach ($raw as $platform => $result) {
            $results[] = PlatformUploadResult::fromArray(
                is_array($result) ? $result : ['value' => $result],
                is_string($platform) ? $platform : null,
            );
        }

        return new self(...$results);
    }

    public function getIterator(): Traversable
    {
        yield from $this->entries;
    }
}
