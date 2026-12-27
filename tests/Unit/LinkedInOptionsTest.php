<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Data\Platforms\LinkedInOptions;
use Softgeng\UploadPost\Data\PlatformUploadResult;
use Softgeng\UploadPost\Support\MultipartPayload;

test('LinkedIn video attaches a local subtitle stream', function (): void {
    (new LinkedInOptions(linkedin_subtitles: __FILE__))->addTo($payload = new MultipartPayload);
    $part = $payload->all()[0];
    expect($part['name'])->toBe('linkedin_subtitles')
        ->and($part['filename'])->toBe(basename(__FILE__))
        ->and(stream_get_contents($part['contents']))->toBe(file_get_contents(__FILE__));
});

test('LinkedIn documents send native and decoded targeting once', function (): void {
    $native = new LinkedInOptions(
        linkedin_title: 'Post',
        linkedin_target_geo_locations: ['urn:li:geo:1', 'urn:li:geo:2'],
        linkedin_target_industries: ['urn:li:industry:3'],
        linkedin_target_entities: ['seniorities' => ['urn:li:seniority:4']],
        linkedin_target_check_audience: false,
    );
    $decoded = LinkedInOptions::fromArray([
        'linkedin_title' => 'Post',
        'linkedin_target_geo_locations' => 'urn:li:geo:1, urn:li:geo:2',
        'linkedin_target_industries' => '["urn:li:industry:3"]',
        'linkedin_target_entities' => '{"seniorities":["urn:li:seniority:4"]}',
        'linkedin_target_check_audience' => 'false',
    ]);
    expect($decoded->toArray())->toBe($native->toArray());
    foreach ([$native, $decoded, LinkedInOptions::fromArray($native->toArray())] as $options) {
        expect((new PlatformOptions(linkedin: $options))->addTo(new MultipartPayload)->all())->toBe([
            ['name' => 'linkedin_target_geo_locations', 'contents' => '["urn:li:geo:1","urn:li:geo:2"]'],
            ['name' => 'linkedin_target_industries', 'contents' => '["urn:li:industry:3"]'],
            ['name' => 'linkedin_target_entities', 'contents' => '{"seniorities":["urn:li:seniority:4"]}'],
            ['name' => 'linkedin_target_check_audience', 'contents' => 'false'],
            ['name' => 'linkedin_title', 'contents' => 'Post'],
        ]);
    }
});

test('LinkedIn rejects malformed targeting by field', function (string $field, mixed $value): void {
    expect(fn (): LinkedInOptions => LinkedInOptions::fromArray([$field => $value]))->toThrow(InvalidArgumentException::class, $field);
    if (is_array($value)) {
        expect(fn (): LinkedInOptions => new LinkedInOptions(...[$field => $value]))->toThrow(InvalidArgumentException::class, $field);
    }
})->with([
    ['linkedin_target_entities', ['invalid']],
    ['linkedin_target_entities', '{broken'],
    ['linkedin_target_geo_locations', '[broken'],
    ['linkedin_target_geo_locations', '{}'],
    ['linkedin_target_geo_locations', ['key' => 'value']],
    ['linkedin_target_geo_locations', [1]],
]);

test('LinkedIn sends every set field whatever the upload type', function (): void {
    $options = new LinkedInOptions(target_linkedin_page_id: 'personal', linkedin_alt_text: ['Alt'], linkedin_subtitles_url: 'https://example.com/en.srt', linkedin_poll_question: 'Q?', linkedin_target_interface_locales: ['en_US']);
    $options->addTo($payload = new MultipartPayload);

    expect(array_column($payload->all(), 'contents', 'name'))->toBe([
        'target_linkedin_page_id' => 'personal',
        'linkedin_target_interface_locales' => '["en_US"]',
        'linkedin_subtitles_url' => 'https://example.com/en.srt',
        'linkedin_alt_text' => 'Alt',
        'linkedin_poll_question' => 'Q?',
    ])->and(fn (): LinkedInOptions => new LinkedInOptions(linkedin_subtitles: 'https://example.com/en.srt'))
        ->toThrow(InvalidArgumentException::class, 'URLs must use linkedin_subtitles_url instead of linkedin_subtitles.');
});

test('LinkedIn exposes audience counts even on failure', function (): void {
    expect((new PlatformUploadResult([], audience_count: 0))->audience_count)->toBe(0)
        ->and(PlatformUploadResult::fromArray(['success' => true, 'audience_count' => '350'])->audience_count)->toBe(350)
        ->and(PlatformUploadResult::fromArray(['success' => false, 'audience_count' => 0])->audience_count)->toBe(0)
        ->and(PlatformUploadResult::fromArray(['audience_count' => null])->audience_count)->toBeNull()
        ->and(PlatformUploadResult::fromArray([])->audience_count)->toBeNull();
});
