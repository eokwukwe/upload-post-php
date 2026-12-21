<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data\Platforms;

use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\UploadType;
use Softgeng\UploadPost\Support\MultipartPayload;

final readonly class TelegramOptions
{
    use InteractsWithData;

    public function __construct(
        public ?string $telegram_parse_mode = null,
        public ?bool $telegram_has_spoiler = null,
        public ?bool $telegram_as_document = null,
        public ?bool $telegram_disable_notification = null,
        public ?bool $telegram_protect_content = null,
        public ?string $telegram_title = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            telegram_parse_mode: self::stringOrNull($data['telegram_parse_mode'] ?? null),
            telegram_has_spoiler: self::requestBool($data['telegram_has_spoiler'] ?? null, 'telegram_has_spoiler'),
            telegram_as_document: self::requestBool($data['telegram_as_document'] ?? null, 'telegram_as_document'),
            telegram_disable_notification: self::requestBool($data['telegram_disable_notification'] ?? null, 'telegram_disable_notification'),
            telegram_protect_content: self::requestBool($data['telegram_protect_content'] ?? null, 'telegram_protect_content'),
            telegram_title: self::stringOrNull($data['telegram_title'] ?? null),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::withoutBlankValues([
            'telegram_parse_mode' => $this->telegram_parse_mode,
            'telegram_has_spoiler' => $this->telegram_has_spoiler,
            'telegram_as_document' => $this->telegram_as_document,
            'telegram_disable_notification' => $this->telegram_disable_notification,
            'telegram_protect_content' => $this->telegram_protect_content,
            'telegram_title' => $this->telegram_title,
        ]);
    }

    public function addTo(MultipartPayload $payload, UploadType $type): void
    {
        $payload->field('telegram_parse_mode', $this->telegram_parse_mode);
        $payload->field('telegram_title', $this->telegram_title);
        $payload->field('telegram_disable_notification', $this->telegram_disable_notification);
        $payload->field('telegram_protect_content', $this->telegram_protect_content);

        if ($type === UploadType::Video) {
            $payload->field('telegram_has_spoiler', $this->telegram_has_spoiler);
            $payload->field('telegram_as_document', $this->telegram_as_document);
        }

        if ($type === UploadType::Photos) {
            $payload->field('telegram_has_spoiler', $this->telegram_has_spoiler);
        }
    }
}
