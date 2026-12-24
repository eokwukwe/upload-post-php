<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\LinkedInPollDuration;
use Softgeng\UploadPost\Enums\LinkedInVisibility;
use Softgeng\UploadPost\Enums\UploadType;
use Softgeng\UploadPost\Support\Media;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class LinkedInOptions
{
    use InteractsWithData;

    /**
     * @param  list<string>  $linkedin_alt_text
     * @param  list<string>  $linkedin_poll_options
     * @param  list<string>  $linkedin_target_geo_locations
     * @param  list<string>  $linkedin_target_industries
     * @param  list<string>  $linkedin_target_seniorities
     * @param  list<string>  $linkedin_target_job_functions
     * @param  list<string>  $linkedin_target_degrees
     * @param  list<string>  $linkedin_target_fields_of_study
     * @param  list<string>  $linkedin_target_organizations
     * @param  list<string>  $linkedin_target_staff_count_ranges
     * @param  list<string>  $linkedin_target_interface_locales
     * @param  array<string,mixed>  $linkedin_target_entities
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
        public array $linkedin_target_geo_locations = [],
        public array $linkedin_target_industries = [],
        public array $linkedin_target_seniorities = [],
        public array $linkedin_target_job_functions = [],
        public array $linkedin_target_degrees = [],
        public array $linkedin_target_fields_of_study = [],
        public array $linkedin_target_organizations = [],
        public array $linkedin_target_staff_count_ranges = [],
        public array $linkedin_target_interface_locales = [],
        public array $linkedin_target_entities = [],
        public ?bool $linkedin_target_check_audience = null,
    ) {
        foreach ($this->targeting() as $field => $values) {
            if (in_array(strtolower(trim((string) $target_linkedin_page_id)), ['personal', 'person', 'me', 'member'], true)) {
                throw new InvalidArgumentException("{$field} requires a LinkedIn company page.");
            }
            if ($field === 'linkedin_target_entities') {
                if (array_is_list($values)) {
                    throw new InvalidArgumentException('linkedin_target_entities must be an object.');
                }

                continue;
            }
            self::targetList($field, $values);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);
        $targets = [];
        $entities = $data['linkedin_target_entities'] ?? [];
        if (is_string($entities)) {
            $entities = json_decode($entities, true);
            if ($entities === []) {
                throw new InvalidArgumentException('linkedin_target_entities must be a nonempty object.');
            }
        }
        if (! is_array($entities)) {
            throw new InvalidArgumentException('linkedin_target_entities must be an object.');
        }
        foreach ($data as $field => $value) {
            if (str_starts_with($field, 'linkedin_target_') && ! in_array($field, ['linkedin_target_entities', 'linkedin_target_check_audience'], true) && $value !== null) {
                if (is_string($value)) {
                    $value = trim($value);
                    $value = str_starts_with($value, '[') || str_starts_with($value, '{')
                        ? json_decode($value)
                        : array_map(trim(...), explode(',', $value));
                }
                $targets[$field] = self::targetList($field, $value);
            }
        }

        return new self(
            visibility: self::requestEnum($data['visibility'] ?? null, 'visibility', LinkedInVisibility::class),
            target_linkedin_page_id: self::requestString($data['target_linkedin_page_id'] ?? null, 'target_linkedin_page_id'),
            linkedin_link_url: self::requestString($data['linkedin_link_url'] ?? null, 'linkedin_link_url'),
            linkedin_disable_reshare: self::requestBool($data['linkedin_disable_reshare'] ?? null, 'linkedin_disable_reshare'),
            linkedin_alt_text: self::stringListOrStringOrNull($data['linkedin_alt_text'] ?? null, 'linkedin_alt_text'),
            linkedin_subtitles: self::mediaInputOrNull($data['linkedin_subtitles'] ?? null, 'linkedin_subtitles'),
            linkedin_subtitles_url: self::requestString($data['linkedin_subtitles_url'] ?? null, 'linkedin_subtitles_url'),
            linkedin_subtitles_text: self::requestString($data['linkedin_subtitles_text'] ?? null, 'linkedin_subtitles_text'),
            linkedin_link_title: self::requestString($data['linkedin_link_title'] ?? null, 'linkedin_link_title'),
            linkedin_link_description: self::requestString($data['linkedin_link_description'] ?? null, 'linkedin_link_description'),
            linkedin_thumbnail_alt_text: self::requestString($data['linkedin_thumbnail_alt_text'] ?? null, 'linkedin_thumbnail_alt_text'),
            linkedin_poll_question: self::requestString($data['linkedin_poll_question'] ?? null, 'linkedin_poll_question'),
            linkedin_poll_options: self::stringListFrom($data['linkedin_poll_options'] ?? [], 'linkedin_poll_options'),
            linkedin_poll_duration: self::linkedinPollDurationFrom($data['linkedin_poll_duration'] ?? null),
            linkedin_title: self::requestString($data['linkedin_title'] ?? null, 'linkedin_title'),
            linkedin_description: self::requestString($data['linkedin_description'] ?? null, 'linkedin_description'),
            linkedin_first_comment: self::requestString($data['linkedin_first_comment'] ?? null, 'linkedin_first_comment'),
            linkedin_target_geo_locations: $targets['linkedin_target_geo_locations'] ?? [],
            linkedin_target_industries: $targets['linkedin_target_industries'] ?? [],
            linkedin_target_seniorities: $targets['linkedin_target_seniorities'] ?? [],
            linkedin_target_job_functions: $targets['linkedin_target_job_functions'] ?? [],
            linkedin_target_degrees: $targets['linkedin_target_degrees'] ?? [],
            linkedin_target_fields_of_study: $targets['linkedin_target_fields_of_study'] ?? [],
            linkedin_target_organizations: $targets['linkedin_target_organizations'] ?? [],
            linkedin_target_staff_count_ranges: $targets['linkedin_target_staff_count_ranges'] ?? [],
            linkedin_target_interface_locales: $targets['linkedin_target_interface_locales'] ?? [],
            linkedin_target_entities: $entities,
            linkedin_target_check_audience: self::requestBool($data['linkedin_target_check_audience'] ?? null, 'linkedin_target_check_audience'),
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
            'linkedin_target_check_audience' => $this->linkedin_target_check_audience,
            ...$this->targeting(),
        ]);
    }

    public function validateForVideo(): void
    {
        if (self::mediaIsUrl($this->linkedin_subtitles)) {
            throw new InvalidArgumentException('URLs must use linkedin_subtitles_url instead of linkedin_subtitles.');
        }
    }

    public function validateForText(?string $linkUrl): void
    {
        $duration = self::enumValue($this->linkedin_poll_duration);

        if ($duration !== null) {
            $durationValue = is_string($duration) ? strtoupper(trim($duration)) : (string) $duration;

            if (! in_array($durationValue, ['ONE_DAY', 'THREE_DAYS', 'SEVEN_DAYS', 'FOURTEEN_DAYS', '1', '3', '7', '14'], true)) {
                throw new InvalidArgumentException('linkedin_poll_duration must be one of ONE_DAY, THREE_DAYS, SEVEN_DAYS, FOURTEEN_DAYS, 1, 3, 7, or 14.');
            }
        }

        $hasQuestion = $this->hasText($this->linkedin_poll_question);
        $hasOptions = $this->linkedin_poll_options !== [];

        if (! $hasQuestion && ! $hasOptions) {
            return;
        }

        if (! $hasQuestion) {
            throw new InvalidArgumentException('linkedin_poll_question is required when linkedin_poll_options is set.');
        }

        if (! $hasOptions) {
            throw new InvalidArgumentException('linkedin_poll_options is required when linkedin_poll_question is set.');
        }

        if (mb_strlen(trim((string) $this->linkedin_poll_question)) > 140) {
            throw new InvalidArgumentException('linkedin_poll_question must be 140 characters or fewer.');
        }

        if (count($this->linkedin_poll_options) < 2 || count($this->linkedin_poll_options) > 4) {
            throw new InvalidArgumentException('linkedin_poll_options must contain between 2 and 4 options.');
        }

        foreach ($this->linkedin_poll_options as $option) {
            if (mb_strlen($option) > 30) {
                throw new InvalidArgumentException('Each LinkedIn poll option must be 30 characters or fewer.');
            }
        }

        if ($this->hasText($this->linkedin_link_url) || $this->hasText($linkUrl)) {
            throw new InvalidArgumentException('LinkedIn polls cannot be combined with link previews.');
        }
    }

    public function addTo(MultipartPayload $payload, UploadType $type, ?string $linkUrl = null): void
    {
        $payload->field('visibility', $this->visibility);

        $payload->field('target_linkedin_page_id', $this->target_linkedin_page_id);
        foreach ($this->targeting() as $field => $values) {
            $payload->json($field, $values);
        }
        $payload->field('linkedin_target_check_audience', $this->linkedin_target_check_audience);
        $payload->field('linkedin_first_comment', $this->linkedin_first_comment);
        if ($type === UploadType::Document) {
            return;
        }

        if ($type === UploadType::Text) {
            $payload->field('linkedin_link_url', $this->linkedin_link_url ?? $linkUrl);
        }
        $payload->field('linkedin_title', $this->linkedin_title);
        $payload->field('linkedin_disable_reshare', $this->linkedin_disable_reshare);

        if ($type === UploadType::Video) {
            $payload->field('linkedin_description', $this->linkedin_description);
            if ($this->linkedin_subtitles !== null) {
                $payload->media('linkedin_subtitles', $this->linkedin_subtitles instanceof Media ? $this->linkedin_subtitles : Media::from($this->linkedin_subtitles));
            }
            $payload->field('linkedin_subtitles_url', $this->linkedin_subtitles_url);
            $payload->field('linkedin_subtitles_text', $this->linkedin_subtitles_text);
        }

        if ($type === UploadType::Photos) {
            $payload->field('linkedin_description', $this->linkedin_description);
            $payload->field('linkedin_alt_text', $this->linkedin_alt_text);
        }

        if ($type === UploadType::Text) {
            $payload->field('linkedin_link_title', $this->linkedin_link_title);
            $payload->field('linkedin_link_description', $this->linkedin_link_description);
            $payload->field('linkedin_thumbnail_alt_text', $this->linkedin_thumbnail_alt_text);
            $payload->field('linkedin_poll_question', $this->linkedin_poll_question);
            $payload->field('linkedin_poll_options[]', $this->linkedin_poll_options);
            $payload->field('linkedin_poll_duration', $this->linkedin_poll_duration);
        }
    }

    /** @return list<string> */
    private static function targetList(string $field, mixed $values): array
    {
        if (! is_array($values) || ! array_is_list($values)) {
            throw new InvalidArgumentException("{$field} must be a list.");
        }
        $result = [];
        foreach ($values as $value) {
            if (! is_string($value) || trim($value) === '') {
                throw new InvalidArgumentException("{$field} requires nonempty strings.");
            }
            $result[] = $value;
        }

        return $result;
    }

    private static function linkedinPollDurationFrom(mixed $value): LinkedInPollDuration|int|string|null
    {
        if ($value === null || $value instanceof LinkedInPollDuration || is_int($value)) {
            return $value;
        }

        if (! is_string($value)) {
            throw new InvalidArgumentException('linkedin_poll_duration must be a string, integer or LinkedInPollDuration.');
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

    /** @return array<string,array<array-key,mixed>> */
    private function targeting(): array
    {
        return array_filter(get_object_vars($this), static fn ($value, $key): bool => str_starts_with($key, 'linkedin_target_') && is_array($value) && $value !== [], ARRAY_FILTER_USE_BOTH);
    }
}
