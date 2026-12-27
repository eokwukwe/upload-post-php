<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Enums\CommentAction;
use Softgeng\UploadPost\Enums\Platform;

final readonly class CommentActionData extends CommentRequestData
{
    public function __construct(
        public Platform $platform,
        public string $user,
        public CommentAction $action,
        public ?string $comment_id = null,
        public ?string $post_id = null,
        public ?string $message = null,
        public ?bool $ban_author = null,
    ) {
        self::requireCommentValue($this->user, 'user');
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
            action: self::requestEnum($data['action'] ?? null, 'action', CommentAction::class)
                ?? throw new InvalidArgumentException('action is required.'),
            comment_id: self::requestString($data['comment_id'] ?? null, 'comment_id'),
            post_id: self::requestString($data['post_id'] ?? null, 'post_id'),
            message: self::requestString($data['message'] ?? null, 'message'),
            ban_author: self::requestBool($data['ban_author'] ?? null, 'ban_author'),
        );
    }

    /**
     * @return array<string, string|bool>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'platform' => $this->platform->value,
            'user' => $this->user,
            'action' => $this->action->value,
            'comment_id' => $this->comment_id,
            'post_id' => $this->post_id,
            'message' => $this->message,
            'ban_author' => $this->ban_author,
        ]);
    }
}
