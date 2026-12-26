<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Enums\Platform;

final readonly class CreateCommentData extends CommentRequestData
{
    public function __construct(
        public string $user,
        public ?string $message = null,
        public Platform $platform = Platform::Instagram,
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
        $platform = $this->platform->value;

        if ($platform !== Platform::TikTok->value || ($this->image_url === null && $this->image === null)) {
            self::requireCommentValue($this->message, 'message');
        }

        if ($platform === Platform::TikTok->value) {
            self::requireCommentValue($this->post_id, 'post_id');

            if (self::hasCommentValue($this->post_url)) {
                throw new InvalidArgumentException('post_url cannot be used for TikTok comments; use post_id.');
            }
        } else {
            self::requireExactlyOneCommentTarget([$this->comment_id, $this->post_id, $this->post_url]);
        }

        if ($platform !== Platform::Facebook->value
            && ($this->attachment_url !== null || $this->attachment_share_url !== null)) {
            throw new InvalidArgumentException('attachment_url and attachment_share_url are only supported for Facebook comments.');
        }

        if ($platform !== Platform::LinkedIn->value && $this->target_linkedin_page_id !== null) {
            throw new InvalidArgumentException('target_linkedin_page_id is only supported for LinkedIn comments.');
        }

        if ($platform !== Platform::TikTok->value && ($this->image_url !== null || $this->image !== null)) {
            throw new InvalidArgumentException('image_url and image are only supported for TikTok comments.');
        }

        if (self::mediaIsUrl($this->image)) {
            throw new InvalidArgumentException('image must be a local file input; use image_url for URLs.');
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
            message: self::requestString($data['message'] ?? null, 'message'),
            platform: self::commentPlatformFrom($data['platform'] ?? null),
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
