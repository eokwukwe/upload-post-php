<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\Responses\StatusResponse;
use Softgeng\UploadPost\Data\Responses\UploadResponse;
use Softgeng\UploadPost\Enums\Platform;

test('every supported destination has a matching result property', function (): void {
    $names = array_column(Platform::cases(), 'value');
    $raw = array_fill_keys($names, ['success' => true]);
    $results = UploadResponse::fromArray(['results' => $raw])->results;
    expect(array_keys(iterator_to_array($results)))->toBe($names);
    foreach ($results as $name => $result) {
        expect($results->{$name})->toBe($result);
    }
});

test('status results keep every listed entry in order and skip entries that are not objects', function (): void {
    $raw = ['results' => [
        ['platform' => 'x', 'success' => false],
        ['platform' => 'future', 'post_id' => '123'],
        ['platform' => 'x', 'success' => true],
        ['error' => 'Missing destination'],
        null,
    ]];
    $status = StatusResponse::fromArray($raw);

    expect(array_map(static fn (Softgeng\UploadPost\Data\PlatformUploadResult $result): ?string => $result->platform, $status->results))->toBe(['x', 'future', 'x', null])
        ->and($status->results[0]->success)->toBeFalse()
        ->and($status->results[2]->success)->toBeTrue()
        ->and($status->results[1]->post_id)->toBe('123')
        ->and($status->results[3]->error)->toBe('Missing destination')
        ->and($status->toArray())->toBe($raw)
        ->and(iterator_to_array(UploadResponse::fromArray([])->results))->toBe([]);
});

test('upload results read each platform from its own key without a platform field', function (): void {
    $results = UploadResponse::fromArray(['results' => [
        'youtube' => ['success' => true, 'url' => 'https://youtu.be/1', 'id' => 'not-a-post-id'],
        'tiktok' => ['success' => true, 'post_url' => 'https://tiktok.com/1'],
    ]])->results;

    expect($results->youtube?->platform)->toBeNull()
        ->and($results->youtube?->url)->toBe('https://youtu.be/1')
        ->and($results->youtube?->post_url)->toBeNull()
        ->and($results->youtube?->post_id)->toBeNull()
        ->and($results->tiktok?->url)->toBeNull()
        ->and($results->tiktok?->post_url)->toBe('https://tiktok.com/1');
});
