<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Enums\CommentAction;
use Softgeng\UploadPost\Enums\Platform;

final readonly class CommentActionData extends CommentRequestData
{
    public function __construct(
        public string $user,
        public CommentAction $action,
        public Platform $platform = Platform::Instagram,
        public ?string $comment_id = null,
        public ?string $post_id = null,
        public ?string $message = null,
        public ?bool $ban_author = null,
    ) {
        self::requireCommentValue($this->user, 'user');

        $platform = self::commentPlatform($this->platform, self::ACTION_PLATFORMS, 'moderating');
        $action = $this->action->value;

        $supportedActions = [
            Platform::TikTok->value => ['hide', 'unhide', 'like', 'unlike', 'pin', 'unpin'],
            Platform::Facebook->value => ['hide', 'unhide', 'like', 'unlike', 'edit'],
            Platform::Instagram->value => ['hide', 'unhide', 'enable_comments', 'disable_comments'],
            Platform::YouTube->value => ['hide', 'unhide', 'hold'],
            Platform::Threads->value => ['hide', 'unhide', 'approve', 'ignore'],
            Platform::X->value => ['like', 'unlike'],
        ][$platform] ?? [];

        if (! in_array($action, $supportedActions, true)) {
            throw new InvalidArgumentException("{$action} is not supported for {$platform} comments.");
        }

        if ($platform === Platform::Instagram->value && in_array($action, ['enable_comments', 'disable_comments'], true)) {
            self::requireCommentValue($this->post_id, 'post_id');
        } else {
            self::requireCommentValue($this->comment_id, 'comment_id');
        }

        if (($platform === Platform::TikTok->value && in_array($action, ['hide', 'unhide', 'pin', 'unpin'], true))
            || $platform === Platform::YouTube->value) {
            self::requireCommentValue($this->post_id, 'post_id');
        }

        if ($platform === Platform::Facebook->value && $action === 'edit') {
            self::requireCommentValue($this->message, 'message');
        }

        if ($this->ban_author !== null && ($platform !== Platform::YouTube->value || $action !== 'hide')) {
            throw new InvalidArgumentException('ban_author is only supported for YouTube hide actions.');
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
            action: self::requestEnum($data['action'] ?? null, 'action', CommentAction::class)
                ?? throw new InvalidArgumentException('action is required.'),
            platform: self::commentPlatformFrom($data['platform'] ?? null),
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
            'platform' => self::commentPlatform($this->platform, self::ACTION_PLATFORMS, 'moderating'),
            'user' => $this->user,
            'action' => $this->action->value,
            'comment_id' => $this->comment_id,
            'post_id' => $this->post_id,
            'message' => $this->message,
            'ban_author' => $this->ban_author,
        ]);
    }
}
