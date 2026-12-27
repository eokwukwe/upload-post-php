<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Responses;

final readonly class EditPostResponse extends ApiResponse
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  list<string>  $edit_history_post_ids
     * @param  list<string>  $updated
     * @param  list<string>  $updated_fields
     * @param  array<int|string, mixed>  $snippet
     * @param  array<int|string, mixed>  $status
     * @param  array<int|string, mixed>  $localizations
     * @param  array<int|string, mixed>  $changes
     * @param  array<int|string, mixed>  $not_applied  YouTube values it accepted but did not keep
     * @param  list<string>  $warnings
     */
    public function __construct(
        array $raw,
        public ?bool $success = null,
        public ?string $message = null,
        public ?string $platform = null,
        public ?string $post_id = null,
        public ?string $previous_post_id = null,
        public array $edit_history_post_ids = [],
        public ?string $url = null,
        public array $updated = [],
        public array $updated_fields = [],
        public array $snippet = [],
        public array $status = [],
        public array $localizations = [],
        public array $changes = [],
        public array $not_applied = [],
        public array $warnings = [],
    ) {
        parent::__construct($raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            $raw,
            success: self::boolOrNull($raw['success'] ?? null),
            message: self::stringOrNull($raw['message'] ?? null),
            platform: self::stringOrNull($raw['platform'] ?? null),
            // X answers a new post_id: use it from now on.
            post_id: self::stringOrNull($raw['post_id'] ?? null),
            previous_post_id: self::stringOrNull($raw['previous_post_id'] ?? null),
            edit_history_post_ids: self::stringsOf($raw['edit_history_post_ids'] ?? null),
            url: self::stringOrNull($raw['url'] ?? null),
            updated: self::stringsOf($raw['updated'] ?? null),
            updated_fields: self::stringsOf($raw['updated_fields'] ?? null),
            snippet: self::arrayOrEmpty($raw['snippet'] ?? null),
            status: self::arrayOrEmpty($raw['status'] ?? null),
            localizations: self::arrayOrEmpty($raw['localizations'] ?? null),
            changes: self::arrayOrEmpty($raw['changes'] ?? null),
            not_applied: self::arrayOrEmpty($raw['not_applied'] ?? null),
            warnings: self::stringsOf($raw['warnings'] ?? null),
        );
    }
}
