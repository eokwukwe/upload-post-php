<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Data\YouTubeSubtitleData;
use Softgeng\UploadPost\Enums\YouTubeLicense;
use Softgeng\UploadPost\Enums\YouTubePrivacyStatus;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class YouTubeOptions
{
    use InteractsWithData;

    /**
     * @param  list<string>  $tags
     * @param  list<YouTubeSubtitleData>  $youtube_subtitles
     * @param  array<string, array{title:string, description?:string}>  $youtube_localizations
     */
    public function __construct(
        public array $tags = [],
        public ?string $categoryId = null,
        public ?YouTubePrivacyStatus $privacyStatus = null,
        public ?bool $embeddable = null,
        public ?YouTubeLicense $license = null,
        public ?bool $publicStatsViewable = null,
        public ?bool $selfDeclaredMadeForKids = null,
        public ?bool $containsSyntheticMedia = null,
        public ?string $defaultLanguage = null,
        public ?string $defaultAudioLanguage = null,
        public ?string $allowedCountries = null,
        public ?string $blockedCountries = null,
        public ?bool $hasPaidProductPlacement = null,
        public ?string $recordingDate = null,
        public ?string $youtube_playlist_id = null,
        public array $youtube_subtitles = [],
        public ?bool $youtube_notify_subscribers = null,
        public ?string $youtube_publish_at = null,
        public ?string $youtube_title = null,
        public ?string $youtube_description = null,
        public ?string $youtube_first_comment = null,
        public array $youtube_localizations = [],
        public ?string $youtube_brand_partner = null,
    ) {
        if ($youtube_brand_partner !== null && ! preg_match('/^UC[\w-]{22}$/D', $youtube_brand_partner)) {
            throw new InvalidArgumentException('youtube_brand_partner must be a 24-character UC channel ID.');
        }
        if ($youtube_localizations !== [] && ! $this->hasText($defaultLanguage)) {
            throw new InvalidArgumentException('youtube_localizations requires defaultLanguage.');
        }
        $this->validateTracksAndTranslations($youtube_subtitles, $youtube_localizations);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);
        $localizations = $data['youtube_localizations'] ?? [];
        if (is_string($localizations)) {
            $localizations = json_decode($localizations, true);
        }
        if (! is_array($localizations)) {
            throw new InvalidArgumentException('youtube_localizations must be a language map.');
        }
        if (isset($data['youtube_brand_partner']) && ! is_string($data['youtube_brand_partner'])) {
            throw new InvalidArgumentException('youtube_brand_partner must be a string.');
        }

        return new self(
            tags: self::stringListFrom($data['tags'] ?? [], 'tags'),
            categoryId: self::requestString($data['categoryId'] ?? null, 'categoryId'),
            privacyStatus: self::requestEnum($data['privacyStatus'] ?? null, 'privacyStatus', YouTubePrivacyStatus::class),
            embeddable: self::requestBool($data['embeddable'] ?? null, 'embeddable'),
            license: self::requestEnum($data['license'] ?? null, 'license', YouTubeLicense::class),
            publicStatsViewable: self::requestBool($data['publicStatsViewable'] ?? null, 'publicStatsViewable'),
            selfDeclaredMadeForKids: self::requestBool($data['selfDeclaredMadeForKids'] ?? null, 'selfDeclaredMadeForKids'),
            containsSyntheticMedia: self::requestBool($data['containsSyntheticMedia'] ?? null, 'containsSyntheticMedia'),
            defaultLanguage: self::requestString($data['defaultLanguage'] ?? null, 'defaultLanguage'),
            defaultAudioLanguage: self::requestString($data['defaultAudioLanguage'] ?? null, 'defaultAudioLanguage'),
            allowedCountries: self::requestString($data['allowedCountries'] ?? null, 'allowedCountries'),
            blockedCountries: self::requestString($data['blockedCountries'] ?? null, 'blockedCountries'),
            hasPaidProductPlacement: self::requestBool($data['hasPaidProductPlacement'] ?? null, 'hasPaidProductPlacement'),
            recordingDate: self::requestString($data['recordingDate'] ?? null, 'recordingDate'),
            youtube_playlist_id: self::requestString($data['youtube_playlist_id'] ?? null, 'youtube_playlist_id'),
            youtube_subtitles: self::youtubeSubtitlesFrom($data['youtube_subtitles'] ?? []),
            youtube_notify_subscribers: self::requestBool($data['youtube_notify_subscribers'] ?? null, 'youtube_notify_subscribers'),
            youtube_publish_at: self::requestString($data['youtube_publish_at'] ?? null, 'youtube_publish_at'),
            youtube_title: self::requestString($data['youtube_title'] ?? null, 'youtube_title'),
            youtube_description: self::requestString($data['youtube_description'] ?? null, 'youtube_description'),
            youtube_first_comment: self::requestString($data['youtube_first_comment'] ?? null, 'youtube_first_comment'),
            youtube_localizations: $localizations,
            youtube_brand_partner: $data['youtube_brand_partner'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'tags' => $this->tags,
            'categoryId' => $this->categoryId,
            'privacyStatus' => self::enumValue($this->privacyStatus),
            'embeddable' => $this->embeddable,
            'license' => self::enumValue($this->license),
            'publicStatsViewable' => $this->publicStatsViewable,
            'selfDeclaredMadeForKids' => $this->selfDeclaredMadeForKids,
            'containsSyntheticMedia' => $this->containsSyntheticMedia,
            'defaultLanguage' => $this->defaultLanguage,
            'defaultAudioLanguage' => $this->defaultAudioLanguage,
            'allowedCountries' => $this->allowedCountries,
            'blockedCountries' => $this->blockedCountries,
            'hasPaidProductPlacement' => $this->hasPaidProductPlacement,
            'recordingDate' => $this->recordingDate,
            'youtube_localizations' => $this->youtube_localizations,
            'youtube_brand_partner' => $this->youtube_brand_partner,
            'youtube_playlist_id' => $this->youtube_playlist_id,
            'youtube_subtitles' => array_map(
                static fn (YouTubeSubtitleData $subtitle): array => $subtitle->toArray(),
                $this->youtube_subtitles
            ),

            'youtube_notify_subscribers' => $this->youtube_notify_subscribers,
            'youtube_publish_at' => $this->youtube_publish_at,
            'youtube_title' => $this->youtube_title,
            'youtube_description' => $this->youtube_description,
            'youtube_first_comment' => $this->youtube_first_comment,
        ]);
    }

    public function validateForVideo(): void
    {
        if ($this->hasText($this->allowedCountries) && $this->hasText($this->blockedCountries)) {
            throw new InvalidArgumentException('allowedCountries and blockedCountries cannot be used together.');
        }
    }

    public function addTo(MultipartPayload $payload): void
    {
        $payload->field('tags[]', $this->tags)
            ->field('categoryId', $this->categoryId)
            ->field('privacyStatus', $this->privacyStatus)
            ->field('embeddable', $this->embeddable)
            ->field('license', $this->license)
            ->field('publicStatsViewable', $this->publicStatsViewable)
            ->field('selfDeclaredMadeForKids', $this->selfDeclaredMadeForKids)
            ->field('containsSyntheticMedia', $this->containsSyntheticMedia)
            ->field('defaultLanguage', $this->defaultLanguage)
            ->field('defaultAudioLanguage', $this->defaultAudioLanguage)
            ->field('allowedCountries', $this->allowedCountries)
            ->field('blockedCountries', $this->blockedCountries)
            ->field('hasPaidProductPlacement', $this->hasPaidProductPlacement)
            ->field('recordingDate', $this->recordingDate)
            ->json('youtube_localizations', $this->youtube_localizations)
            ->field('youtube_brand_partner', $this->youtube_brand_partner)
            ->field('youtube_playlist_id', $this->youtube_playlist_id);

        foreach ($this->youtube_subtitles as $idx => $subtitle) {
            $subtitle->addTo($payload, (int) $idx);
        }
        $payload->field('youtube_title', $this->youtube_title);
        $payload->field('youtube_description', $this->youtube_description);
        $payload->field('youtube_first_comment', $this->youtube_first_comment);
        $payload->field('youtube_notify_subscribers', $this->youtube_notify_subscribers);
        $payload->field('youtube_publish_at', $this->youtube_publish_at);
    }

    /**
     * @return list<YouTubeSubtitleData>
     */
    private static function youtubeSubtitlesFrom(mixed $value): array
    {
        if (! is_array($value) || ! array_is_list($value)) {
            throw new InvalidArgumentException('youtube_subtitles must be a list.');
        }

        return array_map(static fn (mixed $subtitle): YouTubeSubtitleData => match (true) {
            $subtitle instanceof YouTubeSubtitleData => $subtitle,
            is_array($subtitle) => YouTubeSubtitleData::fromArray($subtitle),
            default => throw new InvalidArgumentException('Invalid youtube_subtitles entry.'),
        }, $value);
    }

    /**
     * @param  array<array-key, mixed>  $youtube_subtitles
     * @param  array<array-key, mixed>  $youtube_localizations
     */
    private function validateTracksAndTranslations(array $youtube_subtitles, array $youtube_localizations): void
    {
        foreach ($youtube_localizations as $language => $translation) {
            if (! is_string($language) || ! preg_match('/^[a-z]{2,8}(?:-[a-z0-9]{1,8})*$/iD', $language)
                || ! is_array($translation) || array_diff_key($translation, ['title' => true, 'description' => true])
                || ! is_string($translation['title'] ?? null) || trim($translation['title']) === '' || mb_strlen($translation['title']) > 100
                || (array_key_exists('description', $translation) && (! is_string($translation['description']) || strlen($translation['description']) > 5000))) {
                throw new InvalidArgumentException("Invalid youtube_localizations entry for {$language}.");
            }
        }
        if (! array_is_list($youtube_subtitles)) {
            throw new InvalidArgumentException('youtube_subtitles must be a list.');
        }
        foreach ($youtube_subtitles as $subtitle) {
            if (! $subtitle instanceof YouTubeSubtitleData) {
                throw new InvalidArgumentException('youtube_subtitles requires YouTubeSubtitleData entries.');
            }
        }
    }
}
