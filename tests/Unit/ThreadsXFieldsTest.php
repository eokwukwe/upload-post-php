<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\Platforms\ThreadsOptions;
use Softgeng\UploadPost\Data\Platforms\XOptions;
use Softgeng\UploadPost\Data\Responses\HistoryResponse;
use Softgeng\UploadPost\Data\Responses\StatusResponse;
use Softgeng\UploadPost\Data\UploadTextData;
use Softgeng\UploadPost\Enums\ThreadsCrossreshareStatus;
use Softgeng\UploadPost\Enums\XVideoCta;
use Softgeng\UploadPost\Support\MultipartPayload;

it('sends the shared text AI label and preserves Threads overrides', function (array $platforms, bool $shared, array $options, array $expected): void {
    $parts = UploadTextData::fromArray([
        'user' => 'profile', 'title' => 'Hello', 'platform' => $platforms,
        'is_ai_generated' => $shared, 'options' => $options,
    ])->toMultipart()->all();
    $labels = array_filter($parts, static fn (array $part): bool => in_array($part['name'], ['is_ai_generated', 'threads_is_made_with_ai'], true));
    expect(array_column($labels, 'contents', 'name'))->toBe($expected)
        ->and($labels)->toHaveCount(count($expected));
})->with([
    [['threads'], true, [], ['is_ai_generated' => 'true']],
    [['threads'], false, [], ['is_ai_generated' => 'false']],
    [['linkedin', 'threads'], true, ['threads' => ['threads_is_made_with_ai' => false]], ['is_ai_generated' => 'true', 'threads_is_made_with_ai' => 'false']],
]);

it('passes shared fields through on text uploads', function (array $input, array $expected): void {
    $parts = UploadTextData::fromArray(['user' => 'profile', 'title' => 'Hello', 'platform' => ['linkedin']] + $input)->toMultipart()->all();
    expect(array_column($parts, 'contents', 'name'))->toMatchArray($expected);
})->with([
    [['is_ai_generated' => true], ['is_ai_generated' => 'true']],
    [['description' => 'Body'], ['description' => 'Body']],
    [['thumbnail_url' => 'https://example.com/a.jpg'], ['thumbnail_url' => 'https://example.com/a.jpg']],
]);

it('separates Instagram Story sharing from Threads success in status and history', function (array $fields, ?ThreadsCrossreshareStatus $expected): void {
    $row = ['platform' => 'threads', 'success' => true] + $fields;
    $status = StatusResponse::fromArray(['results' => [$row]]);
    $history = HistoryResponse::fromArray(['history' => [$row]]);
    foreach ([$status->results[0], $history->history[0]] as $result) {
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

it('sends every set Threads and X field', function (): void {
    $shared = ['threads_location_id' => '12', 'threads_allowlisted_country_codes' => 'US,CA', 'threads_share_to_instagram' => false, 'threads_share_to_instagram_dark_mode' => true, 'threads_enable_reply_approvals' => true, 'threads_is_made_with_ai' => false, 'threads_text_spoilers' => [['offset' => 0, 'length' => 2]]];
    $common = ['threads_location_id' => '12', 'threads_allowlisted_country_codes' => 'US,CA', 'threads_share_to_instagram' => 'false', 'threads_share_to_instagram_dark_mode' => 'true', 'threads_enable_reply_approvals' => 'true', 'threads_is_made_with_ai' => 'false', 'threads_text_spoilers' => '[{"offset":0,"length":2}]'];
    $media = ThreadsOptions::fromArray($shared + ['threads_spoiler_media' => true]);
    $video = new XOptions(x_video_title: 'Trailer', x_video_description: 'Preview', x_video_cta: XVideoCta::WatchNow, x_video_cta_url: 'https://example.org');
    $cases = [
        [ThreadsOptions::fromArray($shared + ['threads_gif_id' => 'a-b', 'threads_ghost_post' => false, 'threads_spoiler_media' => true]), new XOptions(x_clip_post_id: '123', x_clip_start_seconds: 0, x_clip_end_seconds: 5, x_video_title: 'Trailer'), $common + ['threads_gif_id' => 'a-b', 'threads_ghost_post' => 'false', 'threads_spoiler_media' => 'true', 'x_clip_post_id' => '123', 'x_clip_start_seconds' => '0', 'x_clip_end_seconds' => '5', 'x_video_title' => 'Trailer']],
        [$media, $video, $common + ['threads_spoiler_media' => 'true', 'x_video_title' => 'Trailer', 'x_video_description' => 'Preview', 'x_video_cta' => 'watch_now', 'x_video_cta_url' => 'https://example.org']],
    ];

    foreach ($cases as [$threads, $x, $expected]) {
        foreach ([[$threads, $x], [ThreadsOptions::fromArray($threads->toArray()), XOptions::fromArray($x->toArray())]] as [$t, $tweet]) {
            $payload = new MultipartPayload;
            $t->addTo($payload);
            $tweet->addTo($payload);

            expect($payload->all())->toHaveCount(count($expected))
                ->and(array_column($payload->all(), 'contents', 'name'))->toBe($expected);
        }
    }
});

it('sends X store ids once each', function (): void {
    $fields = ['x_video_cta' => 'app_install', 'x_video_cta_app_store_id' => '123', 'x_video_cta_ipad_app_store_id' => '456', 'x_video_cta_play_store_id' => 'org.example'];
    $x = XOptions::fromArray($fields);
    $x->addTo($payload = new MultipartPayload);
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
        $threads->addTo($payload = new MultipartPayload);
        expect($payload->all())->toHaveCount(3)
            ->and(array_column($payload->all(), 'contents', 'name'))->toBe(['threads_text_spoilers' => $json, 'threads_ghost_post' => 'true', 'threads_title' => $title]);
    }
});

it('rejects malformed Threads fields', function (): void {
    expect(fn (): ThreadsOptions => new ThreadsOptions(threads_text_spoilers: ['offset' => 0, 'length' => 1]))->toThrow(InvalidArgumentException::class, 'threads_text_spoilers must be a list.');
    expect(fn (): ThreadsOptions => ThreadsOptions::fromArray(['threads_text_spoilers' => 'invalid']))->toThrow(InvalidArgumentException::class, 'threads_text_spoilers');
    expect(fn (): ThreadsOptions => ThreadsOptions::fromArray(['threads_location_id' => []]))->toThrow(InvalidArgumentException::class, 'threads_location_id');
});

it('rejects malformed X clip and article cover fields', function (): void {
    expect(fn (): XOptions => XOptions::fromArray(['x_clip_post_id' => false]))->toThrow(InvalidArgumentException::class, 'x_clip_post_id');
    expect(fn (): XOptions => XOptions::fromArray(['x_article_cover_media' => 1.5]))->toThrow(InvalidArgumentException::class, 'Invalid x_article_cover_media.');
});

it('sends an X article cover media ID as a plain field', function (): void {
    (new XOptions(x_article_cover_media: '123'))->addTo($payload = new MultipartPayload);

    expect($payload->all())->toBe([['name' => 'x_article_cover_media', 'contents' => '123']]);
});

it('rejects malformed post options', function (): void {
    expect(fn (): ThreadsOptions => ThreadsOptions::fromArray(['threads_text_spoilers' => [['offset' => '0', 'length' => 1]]]))->toThrow(InvalidArgumentException::class, 'Invalid threads_text_spoilers range.');
    expect(fn (): XOptions => XOptions::fromArray(['x_clip_start_seconds' => 0.5]))->toThrow(InvalidArgumentException::class, 'x_clip_start_seconds');
});
