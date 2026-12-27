<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Data;

use InvalidArgumentException;
use Softgeng\UploadPost\Data\Concerns\InteractsWithData;
use Softgeng\UploadPost\Enums\ConnectTheme;
use Softgeng\UploadPost\Enums\JwtLanguage;
use Softgeng\UploadPost\Enums\Platform;

final readonly class GenerateJwtData
{
    use InteractsWithData;

    /**
     * @param  list<Platform>  $platforms
     * @param  JwtLanguage|string|null  $language  Any code is sent, so languages added later work without an SDK release; blank is omitted
     * @param  array<array-key, mixed>|null  $ui_labels  Null leaves the stored labels untouched; an empty array clears them
     * @param  bool|null  $client_approval  Lets the end client approve or reject pending posts from the connect page
     * @param  bool|null  $preserve_settings  Mints the link without changing the profile's saved settings
     * @param  bool|null  $revoke_previous_links  Invalidates every link generated before for this profile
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
        public JwtLanguage|string|null $language = null,
        public ?array $ui_labels = null,
        public ?ConnectTheme $connect_theme = null,
        public ?bool $client_approval = null,
        public ?bool $preserve_settings = null,
        public ?bool $revoke_previous_links = null,
    ) {
        if (trim($this->username) === '') {
            throw new InvalidArgumentException('username is required.');
        }

        self::requirePlatforms($this->platforms, 'platforms');

        // PHP turns digit-only keys into integers, so only the values are checked.
        foreach ($this->ui_labels ?? [] as $label) {
            if (! is_string($label)) {
                throw new InvalidArgumentException('ui_labels must map keys to string values.');
            }
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $data = self::input($data);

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
            language: self::requestString(self::enumValue($data['language'] ?? null), 'language'),
            // A present null clears the labels, as in the API body.
            ui_labels: array_key_exists('ui_labels', $data) ? self::uiLabelsFrom($data['ui_labels']) ?? [] : null,
            connect_theme: self::requestEnum($data['connect_theme'] ?? null, 'connect_theme', ConnectTheme::class),
            client_approval: self::requestBool($data['client_approval'] ?? null, 'client_approval'),
            preserve_settings: self::requestBool($data['preserve_settings'] ?? null, 'preserve_settings'),
            revoke_previous_links: self::requestBool($data['revoke_previous_links'] ?? null, 'revoke_previous_links'),
        );
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        $platforms = self::platformsToValues($this->platforms);
        $language = $this->language instanceof JwtLanguage ? $this->language->value : $this->language;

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
            'language' => $language,
            'connect_theme' => $this->connect_theme?->value,
            'client_approval' => $this->client_approval,
            'preserve_settings' => $this->preserve_settings,
            'revoke_previous_links' => $this->revoke_previous_links,
        ], static fn (string|array|bool|null $v): bool => $v !== null && (! is_string($v) || trim($v) !== ''));

        if ($this->ui_labels !== null) {
            // An empty array clears the labels: generateJwt() sends it as {}.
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
