<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\Platforms\ThreadsOptions;
use Softgeng\UploadPost\Data\Platforms\XOptions;
use Softgeng\UploadPost\Data\Responses\HistoryResponse;
use Softgeng\UploadPost\Data\Responses\StatusResponse;
use Softgeng\UploadPost\Data\UploadTextData;
use Softgeng\UploadPost\Enums\ThreadsCrossreshareStatus;
use Softgeng\UploadPost\Enums\UploadType;
use Softgeng\UploadPost\Enums\XVideoCta;
use Softgeng\UploadPost\Support\MultipartPayload;

it('sends the shared text AI label only with Threads and preserves overrides', function (array $platforms, bool $shared, array $options, array $expected): void {
    $parts = UploadTextData::fromArray([
        'user' => 'profile', 'title' => 'Hello', 'platforms' => $platforms,
        'is_ai_generated' => $shared, 'options' => $options,
    ])->toMultipart()->all();
    $labels = array_filter($parts, static fn (array $part): bool => in_array($part['name'], ['is_ai_generated', 'threads_is_made_with_ai'], true));
    expect(array_column($labels, 'contents', 'name'))->toBe($expected)
        ->and($labels)->toHaveCount(count($expected));
})->with([
    [['threads'], true, [], ['is_ai_generated' => 'true']],
    [['threads'], false, [], ['is_ai_generated' => 'false']],
    [['linkedin'], true, [], []],
    [['linkedin', 'threads'], true, ['threads' => ['threads_is_made_with_ai' => false]], ['is_ai_generated' => 'true', 'threads_is_made_with_ai' => 'false']],
]);

it('separates Instagram Story sharing from Threads success in status and history', function (array $fields, ?ThreadsCrossreshareStatus $expected): void {
    $row = ['platform' => 'threads', 'success' => true] + $fields;
    $status = StatusResponse::fromArray(['results' => ['threads' => $row]]);
    $history = HistoryResponse::fromArray(['history' => [$row]]);
    foreach ([$status->results->threads, $history->history[0]] as $result) {
        expect($result->success)->toBeTrue()
            ->and($result->crossreshare_to_ig_status)->toBe($expected)
            ->and($result->raw)->toBe($row);
    }
})->with([
    [['crossreshare_to_ig_status' => 'SUCCESS'], ThreadsCrossreshareStatus::Success],
    [['crossreshare_to_ig_status' => 'FAILED'], ThreadsCrossreshareStatus::Failed],
    [['crossreshare_to_ig_status' => 'UNKNOWN'], null],
    [[], null],
]);

it('isolates Threads and X multipart fields by endpoint', function (): void {
    $threads = new ThreadsOptions(threads_location_id: '12', threads_allowlisted_country_codes: 'US,CA', threads_share_to_instagram: false, threads_share_to_instagram_dark_mode: true, threads_enable_reply_approvals: true, threads_is_made_with_ai: false, threads_spoiler_media: true, threads_text_spoilers: [['offset' => 0, 'length' => 2]], threads_gif_id: 'a-b', threads_ghost_post: false);
    $x = new XOptions(x_clip_post_id: '123', x_clip_start_seconds: 0, x_clip_end_seconds: 5, x_video_title: 'Trailer', x_video_description: 'Preview', x_video_cta: XVideoCta::WatchNow, x_video_cta_url: 'https://example.org');
    $common = ['threads_location_id' => '12', 'threads_allowlisted_country_codes' => 'US,CA', 'threads_share_to_instagram' => 'false', 'threads_share_to_instagram_dark_mode' => 'true', 'threads_enable_reply_approvals' => 'true', 'threads_is_made_with_ai' => 'false', 'threads_text_spoilers' => '[{"offset":0,"length":2}]'];
    $media = $common + ['threads_spoiler_media' => 'true'];
    foreach ([[$threads, $x], [ThreadsOptions::fromArray($threads->toArray()), XOptions::fromArray(['x_clip_start_seconds' => '0'] + $x->toArray())]] as [$t, $tweet]) {
        $t->validate();
        $t->validateForText();
        $tweet->validateForText();
        $tweet->validateForMedia('video');
        foreach (UploadType::cases() as $type) {
            $payload = new MultipartPayload;
            $t->addTo($payload, $type);
            $tweet->addTo($payload, $type);
            $expected = match ($type) {
                UploadType::Text => $common + ['threads_gif_id' => 'a-b', 'threads_ghost_post' => 'false', 'x_clip_post_id' => '123', 'x_clip_start_seconds' => '0', 'x_clip_end_seconds' => '5'],
                UploadType::Video => $media + ['x_video_title' => 'Trailer', 'x_video_description' => 'Preview', 'x_video_cta' => 'watch_now', 'x_video_cta_url' => 'https://example.org'],
                UploadType::Photos => $media,
                UploadType::Document => [],
            };
            expect($payload->all())->toHaveCount(count($expected))
                ->and(array_column($payload->all(), 'contents', 'name'))->toBe($expected);
        }
    }
});

it('sends X store ids once each', function (): void {
    $fields = ['x_video_cta' => 'app_install', 'x_video_cta_app_store_id' => '123', 'x_video_cta_ipad_app_store_id' => '456', 'x_video_cta_play_store_id' => 'org.example'];
    $x = XOptions::fromArray($fields);
    $x->validateForMedia('video');
    $x->addTo($payload = new MultipartPayload, UploadType::Video);
    expect($payload->all())->toHaveCount(4)->and(array_column($payload->all(), 'contents', 'name'))->toBe($fields);
});

it('delegates ghost post length and spoiler bounds to Upload-Post', function (): void {
    $title = str_repeat('a', 501);
    $ranges = [['offset' => 501, 'length' => 1]];
    $json = json_encode($ranges, JSON_THROW_ON_ERROR);
    foreach ([
        new ThreadsOptions(threads_title: $title, threads_text_spoilers: $ranges, threads_ghost_post: true),
        ThreadsOptions::fromArray(['threads_title' => $title, 'threads_text_spoilers' => $json, 'threads_ghost_post' => true]),
    ] as $threads) {
        $threads->validate();
        $threads->validateForText();
        $threads->addTo($payload = new MultipartPayload, UploadType::Text);
        expect($payload->all())->toHaveCount(3)
            ->and(array_column($payload->all(), 'contents', 'name'))->toBe(['threads_text_spoilers' => $json, 'threads_ghost_post' => 'true', 'threads_title' => $title]);
    }
});

it('rejects malformed Threads fields', function (): void {
    expect(fn (): ThreadsOptions => new ThreadsOptions(threads_text_spoilers: array_fill(0, 11, ['offset' => 0, 'length' => 1])))->toThrow(InvalidArgumentException::class, 'threads_text_spoilers');
    expect(fn (): ThreadsOptions => ThreadsOptions::fromArray(['threads_text_spoilers' => 'invalid']))->toThrow(InvalidArgumentException::class, 'threads_text_spoilers');
    expect(fn (): ThreadsOptions => ThreadsOptions::fromArray(['threads_location_id' => []]))->toThrow(InvalidArgumentException::class, 'threads_location_id');
    expect(fn () => (new ThreadsOptions(threads_location_id: 'abc'))->validate())->toThrow(InvalidArgumentException::class, 'threads_location_id');
    expect(fn () => (new ThreadsOptions(threads_gif_id: 'bad!'))->validateForText())->toThrow(InvalidArgumentException::class, 'threads_gif_id');
});

it('rejects ghost post conflicts', function (array $options): void {
    expect(fn () => ThreadsOptions::fromArray(['threads_ghost_post' => true] + $options)->validateForText())->toThrow(InvalidArgumentException::class, 'threads_ghost_post');
})->with([
    [['threads_reply_to_id' => '123']],
    [['threads_is_made_with_ai' => true]],
    [['threads_enable_reply_approvals' => true]],
    [['threads_long_text_as_post' => true]],
]);

it('rejects invalid X clip and video CTA fields', function (): void {
    expect(fn (): XOptions => XOptions::fromArray(['x_clip_post_id' => false]))->toThrow(InvalidArgumentException::class, 'x_clip_post_id');
    expect(fn () => (new XOptions(x_clip_start_seconds: 0, x_clip_end_seconds: 5))->validateForText())->toThrow(InvalidArgumentException::class, 'x_clip_post_id');
    expect(fn () => (new XOptions(x_video_cta: XVideoCta::AppInstall))->validateForMedia('video'))->toThrow(InvalidArgumentException::class, 'x_video_cta');
    expect(fn () => (new XOptions(x_video_cta_url: 'https://example.org'))->validateForMedia('video'))->toThrow(InvalidArgumentException::class, 'x_video_cta_url');
});

it('rejects malformed post options', function (): void {
    expect(fn () => (new ThreadsOptions(threads_allowlisted_country_codes: 'USA'))->validate())->toThrow(InvalidArgumentException::class, 'threads_allowlisted_country_codes');
    expect(fn () => ThreadsOptions::fromArray(['threads_text_spoilers' => [['offset' => 0, 'length' => 0]]])->validate())->toThrow(InvalidArgumentException::class, 'threads_text_spoilers');
    expect(fn () => (new ThreadsOptions(threads_gif_id: 'gif', threads_ghost_post: true))->validateForText())->toThrow(InvalidArgumentException::class, 'threads_ghost_post');
    expect(fn () => (new XOptions(x_clip_post_id: '123', x_clip_start_seconds: 0, x_clip_end_seconds: 61))->validateForText())->toThrow(InvalidArgumentException::class, 'x_clip_end_seconds');
    expect(fn (): XOptions => XOptions::fromArray(['x_clip_start_seconds' => 0.5]))->toThrow(InvalidArgumentException::class, 'x_clip_start_seconds');
    expect(fn () => (new XOptions(x_video_cta: XVideoCta::VisitSite, x_video_cta_url: 'http://example.org'))->validateForMedia('video'))->toThrow(InvalidArgumentException::class, 'x_video_cta_url');
});
