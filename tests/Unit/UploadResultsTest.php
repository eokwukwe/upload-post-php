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

test('iteration preserves repeated, unknown and unnamed results in response order', function (): void {
    $raw = ['results' => [
        ['platform' => 'x', 'success' => false],
        ['platform' => 'future', 'post_id' => '123'],
        ['platform' => 'x', 'success' => true],
        ['error' => 'Missing destination'],
    ]];
    $status = StatusResponse::fromArray($raw);
    $entries = iterator_to_array($status->results);
    expect($status->results->x->success)->toBeFalse()
        ->and($status->results->youtube)->toBeNull()
        ->and(array_keys($entries))->toBe(['x', 'future', 0, 1])
        ->and(array_column($entries, 'raw'))->toBe($raw['results'])
        ->and($status->toArray())->toBe($raw)
        ->and(iterator_to_array(UploadResponse::fromArray([])->results))->toBe([]);
});
