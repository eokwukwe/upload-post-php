<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Data\Platforms\FacebookOptions;
use Softgeng\UploadPost\Data\Platforms\InstagramOptions;
use Softgeng\UploadPost\Data\Responses\UploadResponse;
use Softgeng\UploadPost\Data\UploadPhotosData;
use Softgeng\UploadPost\Enums\FacebookBackdatedTimeGranularity;
use Softgeng\UploadPost\Enums\FacebookLongReel;
use Softgeng\UploadPost\Enums\FacebookMediaType;
use Softgeng\UploadPost\Enums\InstagramMediaType;
use Softgeng\UploadPost\Enums\InstagramShareMode;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Support\MultipartPayload;

it('keeps Facebook thumbnail status separate from publishing success', function (array $fields, ?bool $expected): void {
    $result = UploadResponse::fromArray(['results' => ['facebook' => ['success' => true] + $fields]])->results->facebook;
    expect($result->success)->toBeTrue()
        ->and($result->thumbnail_set)->toBe($expected)
        ->and($result->thumbnail_error)->toBe($fields['thumbnail_error'] ?? null);
})->with([
    [['thumbnail_set' => false, 'thumbnail_error' => 'Image rejected'], false],
    [['thumbnail_set' => true], true],
    [[], null],
]);

it('sends caption additions and independent sponsors once for mixed photos', function (): void {
    $ig = new InstagramOptions(instagram_description: 'Which?', instagram_poll: ['Yes', 'No'], instagram_poll_extended: false, instagram_paid_partnership: true, instagram_sponsor_ids: ['12', '34']);
    $fb = new FacebookOptions(facebook_sponsor_id: '56');
    foreach ([$ig, InstagramOptions::fromArray($ig->toArray())] as $options) {
        $payload = new MultipartPayload;
        $options->addTo($payload);
        $fb->addTo($payload);
        expect($payload->all())->toHaveCount(6)
            ->and(array_column($payload->all(), 'contents', 'name'))->toBe([
                'instagram_description' => 'Which?', 'instagram_poll' => '["Yes","No"]',
                'instagram_poll_extended' => 'false', 'instagram_paid_partnership' => 'true',
                'instagram_sponsor_ids' => '["12","34"]', 'facebook_sponsor_id' => '56',
            ]);
    }
});

it('sends Reel audio, prompt, placement and duration policy', function (): void {
    $ig = InstagramOptions::fromArray(['instagram_audio_id' => 123, 'instagram_audio_volume' => '1', 'instagram_video_volume' => 100, 'instagram_comment_prompt' => 'true', 'instagram_description' => 'Why?']);
    expect($ig)->toEqual(new InstagramOptions(instagram_description: 'Why?', instagram_comment_prompt: true, instagram_audio_id: '123', instagram_audio_volume: 1, instagram_video_volume: 100));
    $fb = FacebookOptions::fromArray(['facebook_long_reel' => 'trim', 'facebook_place_id' => '42']);
    expect($fb->facebook_long_reel)->toBe(FacebookLongReel::Trim);
    $payload = new MultipartPayload;
    $ig->addTo($payload);
    $fb->addTo($payload);
    expect($payload->all())->toHaveCount(7)
        ->and(array_column($payload->all(), 'contents', 'name'))->toBe([
            'instagram_audio_id' => '123', 'instagram_audio_volume' => '1', 'instagram_video_volume' => '100',
            'instagram_description' => 'Why?', 'instagram_comment_prompt' => 'true',
            'facebook_place_id' => '42', 'facebook_long_reel' => 'trim',
        ]);
});

it('sends Facebook backdating fields', function (): void {
    $fb = new FacebookOptions(facebook_sponsor_id: '12', facebook_backdated_time: '2019-05-04T10:00:00Z', facebook_backdated_time_granularity: FacebookBackdatedTimeGranularity::Day);
    $payload = new MultipartPayload;
    FacebookOptions::fromArray($fb->toArray())->addTo($payload);
    expect($payload->all())->toHaveCount(3)->and(array_column($payload->all(), 'contents', 'name'))->toBe($fb->toArray());
});

it('uploads a Facebook Reel thumbnail once as a file', function (): void {
    $path = tempnam(sys_get_temp_dir(), 'cover');
    try {
        file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));
        $fb = FacebookOptions::fromArray(['facebook_thumbnail' => $path]);
        $payload = new MultipartPayload;
        $fb->addTo($payload);
        expect(array_column($payload->all(), 'name'))->toBe(['facebook_thumbnail']);
        fclose($payload->all()[0]['contents']);
    } finally {
        unlink($path);
    }
});

it('passes Meta fields through whatever the upload or media type', function (): void {
    $upload = new UploadPhotosData(
        photos: ['https://example.com/one.jpg', 'https://example.com/two.jpg'],
        common: new CommonUploadData(user: 'profile', platform: [Platform::Instagram, Platform::Facebook]),
        options: new PlatformOptions(
            instagram: new InstagramOptions(media_type: InstagramMediaType::Stories, share_mode: InstagramShareMode::Custom, cover_url: 'https://example.com/c.jpg', instagram_poll: ['a', 'b'], instagram_comment_prompt: true, instagram_audio_id: '7'),
            facebook: new FacebookOptions(facebook_media_type: FacebookMediaType::Stories, facebook_link_url: 'https://example.com', facebook_secret: true, facebook_targeting: ['geo_locations' => ['countries' => ['US']]], facebook_sponsor_id: '12'),
        ),
    );

    expect(array_column($upload->toMultipart()->all(), 'contents', 'name'))->toMatchArray([
        'media_type' => 'STORIES', 'share_mode' => 'CUSTOM', 'cover_url' => 'https://example.com/c.jpg', 'instagram_audio_id' => '7',
        'instagram_comment_prompt' => 'true', 'instagram_poll' => '["a","b"]', 'facebook_media_type' => 'STORIES',
        'facebook_link_url' => 'https://example.com', 'facebook_secret' => 'true', 'facebook_sponsor_id' => '12',
        'facebook_targeting' => '{"geo_locations":{"countries":["US"]}}',
    ]);
});

it('rejects malformed Facebook options', function (array $data, string $field): void {
    expect(fn (): FacebookOptions => FacebookOptions::fromArray($data))->toThrow(InvalidArgumentException::class, $field);
})->with([
    [['facebook_sponsor_id' => []], 'Invalid facebook_sponsor_id'],
    [['facebook_thumbnail' => false], 'Invalid facebook_thumbnail'],
    [['facebook_thumbnail' => 'https://example.com/a.jpg'], 'facebook_thumbnail requires a local file.'],
    [['cover_image' => 'https://example.com/cover.jpg'], 'URLs must use cover_url instead of cover_image.'],
    [['facebook_backdated_time' => 'yesterday'], 'facebook_backdated_time must be a Unix timestamp or ISO 8601 date.'],
]);

it('sends the shared Reel cover keys once and leaves precedence to Upload-Post', function (): void {
    $names = function (PlatformOptions $options, array $platforms = [Platform::Instagram, Platform::Facebook]): array {
        $options->validate($platforms);
        $parts = $options->addTo(new MultipartPayload)->all();
        foreach ($parts as $part) {
            if (is_resource($part['contents'])) {
                fclose($part['contents']);
            }
        }

        return array_column($parts, 'name');
    };
    $cover = 'https://example.com/cover.jpg';

    expect($names(new PlatformOptions(facebook: new FacebookOptions(cover_url: $cover, cover_image: __FILE__)), [Platform::Facebook]))->toBe(['cover_url', 'cover_image'])
        ->and($names(new PlatformOptions(facebook: new FacebookOptions(facebook_thumbnail: __FILE__, cover_url: $cover)), [Platform::Facebook]))->toEqualCanonicalizing(['facebook_thumbnail', 'cover_url'])
        ->and($names(new PlatformOptions(instagram: new InstagramOptions(cover_url: $cover), facebook: new FacebookOptions(cover_url: $cover))))->toBe(['cover_url'])
        ->and($names(new PlatformOptions(instagram: new InstagramOptions(cover_url: $cover), facebook: new FacebookOptions(cover_image: __FILE__))))->toBe(['cover_url', 'cover_image'])
        ->and($names(new PlatformOptions(instagram: new InstagramOptions(cover_image: __FILE__), facebook: new FacebookOptions(cover_image: new SplFileInfo(__FILE__)))))->toBe(['cover_image'])
        ->and($names(new PlatformOptions(instagram: new InstagramOptions(cover_image: Softgeng\UploadPost\Support\Media::from(__FILE__)), facebook: new FacebookOptions(cover_image: __FILE__))))->toBe(['cover_image'])
        ->and(fn (): array => $names(new PlatformOptions(instagram: new InstagramOptions(cover_url: $cover), facebook: new FacebookOptions(cover_url: 'https://example.com/other.jpg'))))
        ->toThrow(InvalidArgumentException::class, 'cover_url must be the same for Instagram and Facebook.');
});

it('rejects malformed Instagram options', function (array $data, string $field): void {
    expect(fn (): InstagramOptions => InstagramOptions::fromArray($data))->toThrow(InvalidArgumentException::class, $field);
})->with([
    [['instagram_poll' => ['yes', 1]], 'instagram_poll options must be strings'],
    [['instagram_sponsor_ids' => ['a' => '12']], 'instagram_sponsor_ids must be a list'],
    [['instagram_sponsor_ids' => [[]]], 'instagram_sponsor_ids must contain strings or integers'],
    [['instagram_audio_id' => 1.5], 'Invalid instagram_audio_id'],
    [['instagram_audio_volume' => '1.5'], 'instagram_audio_volume must be an integer'],
    [['instagram_poll' => true], 'Invalid instagram_poll'],
    [['instagram_poll' => '{"bad":"x"}'], 'instagram_poll must be a list or an object'],
    [['instagram_description' => []], 'instagram_description must be a string'],
    [['cover_image' => 'https://example.com/cover.jpg'], 'URLs must use cover_url instead of cover_image.'],
]);

it('accepts Instagram sponsor ids as JSON or CSV', function (): void {
    expect(fn (): InstagramOptions => new InstagramOptions(instagram_sponsor_ids: '["1","2"]'))->not->toThrow(InvalidArgumentException::class)
        ->and(fn (): InstagramOptions => new InstagramOptions(instagram_sponsor_ids: '1, 2'))->not->toThrow(InvalidArgumentException::class)
        ->and(fn (): InstagramOptions => new InstagramOptions(instagram_sponsor_ids: '[{}]'))->toThrow(InvalidArgumentException::class, 'instagram_sponsor_ids must contain');
});

it('sends Facebook collaborators as a repeated list or as one CSV value', function (): void {
    (new FacebookOptions(facebook_collaborators: ['1', '2']))->addTo($list = new MultipartPayload);
    (new FacebookOptions(facebook_collaborators: '1,2'))->addTo($csv = new MultipartPayload);

    expect($list->all())->toBe([['name' => 'facebook_collaborators[]', 'contents' => '1'], ['name' => 'facebook_collaborators[]', 'contents' => '2']])
        ->and($csv->all())->toBe([['name' => 'facebook_collaborators', 'contents' => '1,2']]);
});
