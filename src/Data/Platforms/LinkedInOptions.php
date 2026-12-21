<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\LinkedInPollDuration;
use Softgeng\UploadPost\Enums\LinkedInVisibility;

final readonly class LinkedInOptions
{
    use InteractsWithData;

    /**
     * @param  list<string>  $linkedin_alt_text
     * @param  list<string>  $linkedin_poll_options
     */
    public function __construct(
        public ?LinkedInVisibility $visibility = null,
        public ?string $target_linkedin_page_id = null,
        public ?string $linkedin_link_url = null,
        public ?bool $linkedin_disable_reshare = null,
        public string|array|null $linkedin_alt_text = null,
        public string|object|null $linkedin_subtitles = null,
        public ?string $linkedin_subtitles_url = null,
        public ?string $linkedin_subtitles_text = null,
        public ?string $linkedin_link_title = null,
        public ?string $linkedin_link_description = null,
        public ?string $linkedin_thumbnail_alt_text = null,
        public ?string $linkedin_poll_question = null,
        public array $linkedin_poll_options = [],
        public LinkedInPollDuration|int|string|null $linkedin_poll_duration = null,
        public ?string $linkedin_title = null,
        public ?string $linkedin_description = null,
        public ?string $linkedin_first_comment = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            visibility: self::requestEnum($data['visibility'] ?? null, 'visibility', LinkedInVisibility::class),
            target_linkedin_page_id: self::stringOrNull($data['target_linkedin_page_id'] ?? null),
            linkedin_link_url: self::stringOrNull($data['linkedin_link_url'] ?? null),
            linkedin_disable_reshare: self::requestBool($data['linkedin_disable_reshare'] ?? null, 'linkedin_disable_reshare'),
            linkedin_alt_text: self::stringListOrStringOrNull($data['linkedin_alt_text'] ?? null),
            linkedin_subtitles: self::mediaInputOrNull($data['linkedin_subtitles'] ?? null),
            linkedin_subtitles_url: self::stringOrNull($data['linkedin_subtitles_url'] ?? null),
            linkedin_subtitles_text: self::stringOrNull($data['linkedin_subtitles_text'] ?? null),
            linkedin_link_title: self::stringOrNull($data['linkedin_link_title'] ?? null),
            linkedin_link_description: self::stringOrNull($data['linkedin_link_description'] ?? null),
            linkedin_thumbnail_alt_text: self::stringOrNull($data['linkedin_thumbnail_alt_text'] ?? null),
            linkedin_poll_question: self::stringOrNull($data['linkedin_poll_question'] ?? null),
            linkedin_poll_options: self::stringListFrom($data['linkedin_poll_options'] ?? []),
            linkedin_poll_duration: self::linkedinPollDurationFrom($data['linkedin_poll_duration'] ?? null),
            linkedin_title: self::stringOrNull($data['linkedin_title'] ?? null),
            linkedin_description: self::stringOrNull($data['linkedin_description'] ?? null),
            linkedin_first_comment: self::stringOrNull($data['linkedin_first_comment'] ?? null),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'visibility' => self::enumValue($this->visibility),
            'target_linkedin_page_id' => $this->target_linkedin_page_id,
            'linkedin_link_url' => $this->linkedin_link_url,
            'linkedin_disable_reshare' => $this->linkedin_disable_reshare,
            'linkedin_alt_text' => $this->linkedin_alt_text,
            'linkedin_subtitles' => $this->linkedin_subtitles,
            'linkedin_subtitles_url' => $this->linkedin_subtitles_url,
            'linkedin_subtitles_text' => $this->linkedin_subtitles_text,
            'linkedin_link_title' => $this->linkedin_link_title,
            'linkedin_link_description' => $this->linkedin_link_description,
            'linkedin_thumbnail_alt_text' => $this->linkedin_thumbnail_alt_text,
            'linkedin_poll_question' => $this->linkedin_poll_question,
            'linkedin_poll_options' => $this->linkedin_poll_options,
            'linkedin_poll_duration' => self::enumValue($this->linkedin_poll_duration),
            'linkedin_title' => $this->linkedin_title,
            'linkedin_description' => $this->linkedin_description,
            'linkedin_first_comment' => $this->linkedin_first_comment,
        ]);
    }

    private static function linkedinPollDurationFrom(mixed $value): LinkedInPollDuration|int|string|null
    {
        if ($value instanceof LinkedInPollDuration || is_int($value)) {
            return $value;
        }

        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $enum = LinkedInPollDuration::tryFrom(strtoupper($value));

        if ($enum !== null) {
            return $enum;
        }

        return ctype_digit($value) ? (int) $value : $value;
    }
}
