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
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\UploadType;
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
    $fb = new FacebookOptions(facebook_sponsor_id: '56', facebook_backdated_time: '123');
    foreach ([$ig, InstagramOptions::fromArray($ig->toArray())] as $options) {
        $payload = new MultipartPayload;
        $options->validateForPhotos();
        $options->addTo($payload, UploadType::Photos);
        $fb->validateForPhotos();
        $fb->addTo($payload, UploadType::Photos);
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
    foreach ([$ig, $fb] as $options) {
        $options->validateForVideo();
        $options->addTo($payload, UploadType::Video);
    }
    expect($payload->all())->toHaveCount(7)
        ->and(array_column($payload->all(), 'contents', 'name'))->toBe([
            'instagram_audio_id' => '123', 'instagram_audio_volume' => '1', 'instagram_video_volume' => '100',
            'instagram_description' => 'Why?', 'instagram_comment_prompt' => 'true',
            'facebook_place_id' => '42', 'facebook_long_reel' => 'trim',
        ]);
});

it('backdates Facebook text only', function (): void {
    $fb = new FacebookOptions(facebook_sponsor_id: '12', facebook_backdated_time: '2019-05-04T10:00:00Z', facebook_backdated_time_granularity: FacebookBackdatedTimeGranularity::Day);
    $payload = new MultipartPayload;
    FacebookOptions::fromArray($fb->toArray())->addTo($payload, UploadType::Text);
    expect($payload->all())->toHaveCount(3)->and(array_column($payload->all(), 'contents', 'name'))->toBe($fb->toArray());
});

it('uploads a Facebook Reel thumbnail once as a file', function (): void {
    $path = tempnam(sys_get_temp_dir(), 'cover');
    try {
        file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));
        $fb = FacebookOptions::fromArray(['facebook_thumbnail' => $path]);
        $fb->validateForVideo();
        $payload = new MultipartPayload;
        $fb->addTo($payload, UploadType::Video);
        expect(array_column($payload->all(), 'name'))->toBe(['facebook_thumbnail']);
        fclose($payload->all()[0]['contents']);
    } finally {
        unlink($path);
    }
});

it('recognizes a single video by its file object name before the file exists', function (): void {
    $payload = new MultipartPayload;
    (new InstagramOptions(share_to_feed: false))->addTo($payload, UploadType::Photos, [new SplFileInfo('clip.MP4')]);
    expect(array_column($payload->all(), 'contents', 'name'))->toBe(['share_to_feed' => 'false']);
});

it('rejects invalid Facebook video options', function (array $data, string $field): void {
    expect(fn () => FacebookOptions::fromArray($data)->validateForVideo())->toThrow(InvalidArgumentException::class, $field);
})->with([
    [['facebook_backdated_time_granularity' => 'day'], 'facebook_backdated_time_granularity requires'],
    [['facebook_sponsor_id' => []], 'Invalid facebook_sponsor_id'],
    [['facebook_thumbnail' => false], 'Invalid facebook_thumbnail'],
    [['facebook_sponsor_id' => '12'], 'facebook_sponsor_id requires Facebook VIDEO'],
    [['facebook_media_type' => 'REELS', 'facebook_secret' => true], 'facebook_secret requires Facebook VIDEO'],
    [['facebook_media_type' => 'VIDEO', 'facebook_long_reel' => 'trim'], 'facebook_long_reel requires'],
]);

it('rejects sponsorship on Facebook photo Stories', function (): void {
    $fb = FacebookOptions::fromArray(['facebook_media_type' => 'STORIES', 'facebook_sponsor_id' => '12']);
    expect(fn () => $fb->validateForPhotos())->toThrow(InvalidArgumentException::class, 'facebook_sponsor_id');
});

it('sends facebook_secret only on Facebook VIDEO uploads', function (): void {
    $video = new FacebookOptions(facebook_media_type: FacebookMediaType::Video, facebook_secret: false);
    $video->validateForVideo();
    $payload = new MultipartPayload;
    $video->addTo($payload, UploadType::Video);

    expect(array_column($payload->all(), 'contents', 'name'))->toMatchArray(['facebook_secret' => 'false'])
        ->and(fn () => (new FacebookOptions(facebook_secret: true))->validateForPhotos())
        ->toThrow(InvalidArgumentException::class, 'facebook_secret is only supported on Facebook video uploads.');
});

it('limits Instagram photo Stories to one photo', function (): void {
    $story = new UploadPhotosData(
        photos: ['https://example.com/one.jpg'],
        common: new CommonUploadData(user: 'profile', platform: [Platform::Instagram]),
        options: new PlatformOptions(instagram: new InstagramOptions(media_type: InstagramMediaType::Stories)),
    );

    expect($story->photos)->toHaveCount(1)
        ->and(fn (): UploadPhotosData => new UploadPhotosData(
            photos: ['https://example.com/one.jpg', 'https://example.com/two.jpg'],
            common: $story->common,
            options: $story->options,
        ))->toThrow(InvalidArgumentException::class, 'Instagram STORIES take one photo per upload.');
});

it('rejects invalid Instagram photo options', function (array $data, string $field): void {
    expect(fn () => InstagramOptions::fromArray($data)->validateForPhotos())->toThrow(InvalidArgumentException::class, $field);
})->with([
    [['instagram_poll' => ['yes', 1]], 'instagram_poll options must be strings'],
    [['instagram_poll_extended' => true], 'instagram_poll_extended'],
    [['instagram_sponsor_ids' => [12], 'instagram_paid_partnership' => false], 'instagram_sponsor_ids conflicts with instagram_paid_partnership=false'],
    [['instagram_sponsor_ids' => ['a' => '12']], 'instagram_sponsor_ids must be a list'],
    [['instagram_sponsor_ids' => [[]]], 'instagram_sponsor_ids must contain strings or integers'],
    [['instagram_audio_id' => 1.5], 'Invalid instagram_audio_id'],
    [['media_type' => 'STORIES', 'instagram_comment_prompt' => true], 'unavailable on Stories'],
    [['media_type' => 'STORIES', 'instagram_audio_id' => 12], 'only available for Reels'],
    [['instagram_audio_volume' => '1.5'], 'instagram_audio_volume must be an integer'],
    [['instagram_poll' => true], 'Invalid instagram_poll'],
    [['instagram_poll' => [], 'instagram_poll_extended' => true], 'instagram_poll must be a list or an object'],
    [['instagram_poll' => ['option_c' => 'a', 'option_d' => 'b']], 'instagram_poll must be a list or an object'],
    [['instagram_description' => []], 'instagram_description must be a string'],
    [['instagram_audio_id' => 12], 'instagram_audio_id requires UploadVideoData'],
]);

it('rejects invalid caption, disclosure, audio and date combinations', function (): void {
    expect(fn (): InstagramOptions => new InstagramOptions(instagram_poll: ['a', 'b'], instagram_comment_prompt: true))->toThrow(InvalidArgumentException::class, 'instagram_comment_prompt')
        ->and(fn (): InstagramOptions => InstagramOptions::fromArray(['instagram_poll' => '{"bad":"x"}']))->toThrow(InvalidArgumentException::class, 'instagram_poll must be a list')
        ->and(fn (): InstagramOptions => new InstagramOptions(instagram_sponsor_ids: '{"a":1}'))->not->toThrow(InvalidArgumentException::class)
        ->and(fn (): InstagramOptions => new InstagramOptions(instagram_sponsor_ids: '[{}]'))->toThrow(InvalidArgumentException::class, 'instagram_sponsor_ids must contain')
        ->and(fn (): InstagramOptions => new InstagramOptions(instagram_video_volume: 50))->toThrow(InvalidArgumentException::class, 'instagram_video_volume requires instagram_audio_id.')
        ->and(fn (): FacebookOptions => new FacebookOptions(facebook_backdated_time: 'yesterday'))->toThrow(InvalidArgumentException::class, 'facebook_backdated_time must be a Unix timestamp or ISO 8601 date.')
        ->and(fn () => (new FacebookOptions(facebook_thumbnail: 'https://example.com/a.jpg'))->validateForVideo())->toThrow(InvalidArgumentException::class, 'facebook_thumbnail');
});
