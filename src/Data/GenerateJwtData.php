<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\JwtLanguage;
use Softgeng\UploadPost\Enums\Platform;

final readonly class GenerateJwtData
{
    use InteractsWithData;

    /**
     * @param  list<Platform>  $platforms
     * @param  array<array-key, mixed>|null  $ui_labels
     */
    public function __construct(
        public string $username,
        public ?string $redirect_url = null,
        public ?string $logo_image = null,
        public ?string $redirect_button_text = null,
        public array $platforms = [],
        public ?bool $show_calendar = null,
        public ?bool $readonly_calendar = null,
        public ?string $connect_title = null,
        public ?string $connect_description = null,
        public ?JwtLanguage $language = null,
        public ?array $ui_labels = null,
    ) {
        if (trim($this->username) === '') {
            throw new InvalidArgumentException('username is required.');
        }

        self::requirePlatforms($this->platforms, 'platforms');

        foreach ($this->ui_labels ?? [] as $key => $label) {
            if (! is_string($key) || ! is_string($label)) {
                throw new InvalidArgumentException('ui_labels must map string keys to string values.');
            }
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        self::checkFields($data);

        return new self(
            username: self::requestString($data['username'] ?? null, 'username') ?? '',
            redirect_url: self::requestString($data['redirect_url'] ?? null, 'redirect_url'),
            logo_image: self::requestString($data['logo_image'] ?? null, 'logo_image'),
            redirect_button_text: self::requestString($data['redirect_button_text'] ?? null, 'redirect_button_text'),
            platforms: self::platformListFrom($data['platforms'] ?? [], 'platforms'),
            show_calendar: self::requestBool($data['show_calendar'] ?? null, 'show_calendar'),
            readonly_calendar: self::requestBool($data['readonly_calendar'] ?? null, 'readonly_calendar'),
            connect_title: self::requestString($data['connect_title'] ?? null, 'connect_title'),
            connect_description: self::requestString($data['connect_description'] ?? null, 'connect_description'),
            language: self::requestEnum($data['language'] ?? null, 'language', JwtLanguage::class),
            ui_labels: self::uiLabelsFrom($data['ui_labels'] ?? null),
        );
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        $platforms = self::platformsToValues($this->platforms);

        $result = array_filter([
            'username' => $this->username,
            'redirect_url' => $this->redirect_url,
            'logo_image' => $this->logo_image,
            'redirect_button_text' => $this->redirect_button_text,
            'platforms' => $platforms === [] ? null : $platforms,
            'show_calendar' => $this->show_calendar,
            'readonly_calendar' => $this->readonly_calendar,
            'connect_title' => $this->connect_title,
            'connect_description' => $this->connect_description,
            'language' => $this->language?->value,
        ], static fn (string|array|bool|null $v): bool => $v !== null && $v !== '');

        if ($this->ui_labels !== null) {
            $result['ui_labels'] = $this->ui_labels;
        }

        return $result;
    }

    /** @return array<mixed>|null */
    private static function uiLabelsFrom(mixed $value): ?array
    {
        if ($value !== null && ! is_array($value)) {
            throw new InvalidArgumentException('ui_labels must be an array.');
        }

        return $value;
    }
}
