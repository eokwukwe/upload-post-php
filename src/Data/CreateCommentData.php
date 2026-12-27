<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Enums\Platform;

final readonly class CreateCommentData extends CommentRequestData
{
    public function __construct(
        public Platform $platform,
        public string $user,
        public ?string $message = null,
        public ?string $comment_id = null,
        public ?string $post_id = null,
        public ?string $post_url = null,
        public ?string $attachment_url = null,
        public ?string $attachment_share_url = null,
        public ?string $target_linkedin_page_id = null,
        public ?string $image_url = null,
        public string|object|null $image = null,
    ) {
        self::requireCommentValue($this->user, 'user');

        if (self::mediaIsUrl($this->image)) {
            throw new InvalidArgumentException('image must be a local file input; use image_url for URLs.');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $data = self::input($data);

        return new self(
            platform: self::commentPlatformFrom($data['platform'] ?? null),
            user: self::requestString($data['user'] ?? null, 'user') ?? '',
            message: self::requestString($data['message'] ?? null, 'message'),
            comment_id: self::requestString($data['comment_id'] ?? null, 'comment_id'),
            post_id: self::requestString($data['post_id'] ?? null, 'post_id'),
            post_url: self::requestString($data['post_url'] ?? null, 'post_url'),
            attachment_url: self::requestString($data['attachment_url'] ?? null, 'attachment_url'),
            attachment_share_url: self::requestString($data['attachment_share_url'] ?? null, 'attachment_share_url'),
            target_linkedin_page_id: self::requestString($data['target_linkedin_page_id'] ?? null, 'target_linkedin_page_id'),
            image_url: self::requestString($data['image_url'] ?? null, 'image_url'),
            image: self::mediaInputOrNull($data['image'] ?? null, 'image'),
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
            'message' => $this->message,
            'comment_id' => $this->comment_id,
            'post_id' => $this->post_id,
            'post_url' => $this->post_url,
            'attachment_url' => $this->attachment_url,
            'attachment_share_url' => $this->attachment_share_url,
            'target_linkedin_page_id' => $this->target_linkedin_page_id,
            'image_url' => $this->image_url,
        ]);
    }
}
