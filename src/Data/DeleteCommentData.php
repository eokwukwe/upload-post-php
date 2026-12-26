<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use Softgeng\UploadPost\Enums\Platform;

final readonly class DeleteCommentData extends CommentRequestData
{
    public function __construct(
        public string $user,
        public string $comment_id,
        public Platform $platform = Platform::Instagram,
        public ?string $post_id = null,
    ) {
        self::requireCommentValue($this->user, 'user');
        self::requireCommentValue($this->comment_id, 'comment_id');

        $platform = $this->platform->value;

        if ($platform === Platform::LinkedIn->value) {
            self::requireCommentValue($this->post_id, 'post_id');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            user: self::requestString($data['user'] ?? null, 'user') ?? '',
            comment_id: self::requestString($data['comment_id'] ?? null, 'comment_id') ?? '',
            platform: self::commentPlatformFrom($data['platform'] ?? null),
            post_id: self::requestString($data['post_id'] ?? null, 'post_id'),
        );
    }

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'platform' => $this->platform->value,
            'user' => $this->user,
            'comment_id' => $this->comment_id,
            'post_id' => $this->post_id,
        ]);
    }
}
