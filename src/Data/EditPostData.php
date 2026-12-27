<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\LinkedInVisibility;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\YouTubeLicense;
use Softgeng\UploadPost\Enums\YouTubePrivacyStatus;

/**
 * Changes to a published post. Facebook takes message, X takes text and LinkedIn takes commentary;
 * the YouTube fields keep YouTube's names.
 */
final readonly class EditPostData
{
    use InteractsWithData;

    /**
     * @param  list<string>  $tags
     * @param  array<string, array{title?: string, description?: string}>  $localizations
     * @param  list<string>  $localizations_remove
     */
    public function __construct(
        public Platform $platform,
        public string $user,
        public string $post_id,
        public ?string $message = null,
        public ?string $text = null,
        public ?string $commentary = null,
        public ?bool $is_pinned = null,
        public ?string $scheduled_publish_time = null,
        public ?string $facebook_page_id = null,
        public ?LinkedInVisibility $linkedin_visibility = null,
        public ?bool $linkedin_disable_reshare = null,
        public ?string $title = null,
        public ?string $description = null,
        public array $tags = [],
        public ?YouTubePrivacyStatus $privacyStatus = null,
        public ?string $categoryId = null,
        public ?string $publishAt = null,
        public ?bool $hasPaidProductPlacement = null,
        public ?string $defaultLanguage = null,
        public ?bool $embeddable = null,
        public ?bool $publicStatsViewable = null,
        public ?bool $selfDeclaredMadeForKids = null,
        public ?bool $containsSyntheticMedia = null,
        public ?YouTubeLicense $license = null,
        public ?string $recordingDate = null,
        public array $localizations = [],
        public array $localizations_remove = [],
        public ?string $brand_partner = null,
    ) {
        foreach (['user' => $user, 'post_id' => $post_id] as $field => $value) {
            if (trim($value) === '') {
                throw new InvalidArgumentException("{$field} is required.");
            }
        }
        self::stringListFrom($tags, 'tags');
        self::stringListFrom($localizations_remove, 'localizations_remove');
        self::checkLocalizations($localizations);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $data = self::input($data);
        $localizations = $data['localizations'] ?? [];
        if (! is_array($localizations)) {
            throw new InvalidArgumentException('localizations must map languages to a title and description.');
        }

        return new self(
            platform: self::isBlank($data['platform'] ?? null) ? throw new InvalidArgumentException('platform is required.') : self::platformFrom($data['platform'], 'platform'),
            user: self::requestString($data['user'] ?? null, 'user') ?? '',
            post_id: self::requestString($data['post_id'] ?? null, 'post_id') ?? '',
            message: self::requestString($data['message'] ?? null, 'message'),
            text: self::requestString($data['text'] ?? null, 'text'),
            commentary: self::requestString($data['commentary'] ?? null, 'commentary'),
            is_pinned: self::requestBool($data['is_pinned'] ?? null, 'is_pinned'),
            scheduled_publish_time: self::requestString($data['scheduled_publish_time'] ?? null, 'scheduled_publish_time'),
            facebook_page_id: self::requestString($data['facebook_page_id'] ?? null, 'facebook_page_id'),
            linkedin_visibility: self::requestEnum($data['linkedin_visibility'] ?? null, 'linkedin_visibility', LinkedInVisibility::class),
            linkedin_disable_reshare: self::requestBool($data['linkedin_disable_reshare'] ?? null, 'linkedin_disable_reshare'),
            title: self::requestString($data['title'] ?? null, 'title'),
            description: self::requestString($data['description'] ?? null, 'description'),
            tags: self::stringListFrom($data['tags'] ?? [], 'tags'),
            privacyStatus: self::requestEnum($data['privacyStatus'] ?? null, 'privacyStatus', YouTubePrivacyStatus::class),
            categoryId: self::requestString($data['categoryId'] ?? null, 'categoryId'),
            publishAt: self::requestString($data['publishAt'] ?? null, 'publishAt'),
            hasPaidProductPlacement: self::requestBool($data['hasPaidProductPlacement'] ?? null, 'hasPaidProductPlacement'),
            defaultLanguage: self::requestString($data['defaultLanguage'] ?? null, 'defaultLanguage'),
            embeddable: self::requestBool($data['embeddable'] ?? null, 'embeddable'),
            publicStatsViewable: self::requestBool($data['publicStatsViewable'] ?? null, 'publicStatsViewable'),
            selfDeclaredMadeForKids: self::requestBool($data['selfDeclaredMadeForKids'] ?? null, 'selfDeclaredMadeForKids'),
            containsSyntheticMedia: self::requestBool($data['containsSyntheticMedia'] ?? null, 'containsSyntheticMedia'),
            license: self::requestEnum($data['license'] ?? null, 'license', YouTubeLicense::class),
            recordingDate: self::requestString($data['recordingDate'] ?? null, 'recordingDate'),
            localizations: $localizations,
            localizations_remove: self::stringListFrom($data['localizations_remove'] ?? [], 'localizations_remove'),
            brand_partner: self::requestString($data['brand_partner'] ?? null, 'brand_partner'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'platform' => $this->platform->value,
            'user' => $this->user,
            'post_id' => $this->post_id,
            'message' => $this->message,
            'text' => $this->text,
            'commentary' => $this->commentary,
            'is_pinned' => $this->is_pinned,
            'scheduled_publish_time' => $this->scheduled_publish_time,
            'facebook_page_id' => $this->facebook_page_id,
            'linkedin_visibility' => $this->linkedin_visibility?->value,
            'linkedin_disable_reshare' => $this->linkedin_disable_reshare,
            'title' => $this->title,
            'description' => $this->description,
            'tags' => $this->tags,
            'privacyStatus' => $this->privacyStatus?->value,
            'categoryId' => $this->categoryId,
            'publishAt' => $this->publishAt,
            'hasPaidProductPlacement' => $this->hasPaidProductPlacement,
            'defaultLanguage' => $this->defaultLanguage,
            'embeddable' => $this->embeddable,
            'publicStatsViewable' => $this->publicStatsViewable,
            'selfDeclaredMadeForKids' => $this->selfDeclaredMadeForKids,
            'containsSyntheticMedia' => $this->containsSyntheticMedia,
            'license' => $this->license?->value,
            'recordingDate' => $this->recordingDate,
            'localizations' => $this->localizations,
            'localizations_remove' => $this->localizations_remove,
            'brand_partner' => $this->brand_partner,
        ]);
    }

    /**
     * PHP cannot type map entries, so the constructor checks them.
     *
     * @param  array<array-key, mixed>  $localizations
     */
    private static function checkLocalizations(array $localizations): void
    {
        foreach ($localizations as $language => $translation) {
            if (! is_string($language) || ! is_array($translation) || array_diff_key($translation, ['title' => true, 'description' => true])
                || array_filter($translation, static fn (mixed $value): bool => ! is_string($value))) {
                throw new InvalidArgumentException('localizations must map languages to a title and description.');
            }
        }
    }
}
