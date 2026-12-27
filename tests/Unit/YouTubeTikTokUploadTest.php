<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\Platforms\TikTokOptions;
use Softgeng\UploadPost\Data\Platforms\YouTubeOptions;
use Softgeng\UploadPost\Data\UploadVideoData;
use Softgeng\UploadPost\Data\YouTubeSubtitleData;
use Softgeng\UploadPost\Support\MultipartPayload;

test('YouTube translations, partner and remote tracks round trip as exact multipart fields', function (): void {
    $partner = 'UC'.str_repeat('a', 22);
    $url = 'https://example.org/es.vtt';
    $options = new YouTubeOptions(
        defaultLanguage: 'en',
        youtube_subtitles: [new YouTubeSubtitleData(language: 'es', url: $url)],
        youtube_localizations: ['es' => ['title' => 'Hola']],
        youtube_brand_partner: $partner,
    );
    foreach ([$options, YouTubeOptions::fromArray($options->toArray())] as $youtube) {
        $youtube->addTo($payload = new MultipartPayload);
        expect($payload->all())->toBe([
            ['name' => 'defaultLanguage', 'contents' => 'en'],
            ['name' => 'youtube_localizations', 'contents' => '{"es":{"title":"Hola"}}'],
            ['name' => 'youtube_brand_partner', 'contents' => $partner],
            ['name' => 'youtube_subtitle_language_0', 'contents' => 'es'],
            ['name' => 'youtube_subtitle_url_0', 'contents' => $url],
        ]);
    }
});

test('an empty subtitle name requests the default unnamed track', function (): void {
    $track = new YouTubeSubtitleData(language: 'en', name: '', url: 'https://example.org/en.vtt');
    foreach ([$track, YouTubeSubtitleData::fromArray($track->toArray())] as $subtitle) {
        $subtitle->addTo($payload = new MultipartPayload, 1);
        expect(array_column($payload->all(), 'contents', 'name'))->toHaveKey('youtube_subtitle_name_1', '');
    }
});

test('TikTok disclosure preserves false', function (): void {
    $options = new TikTokOptions(disclose_commercial: true, your_brand: false, branded_content: true);
    foreach ([$options, TikTokOptions::fromArray($options->toArray())] as $tiktok) {
        $tiktok->addTo($payload = new MultipartPayload);
        expect($payload->all())->toBe([
            ['name' => 'disclose_commercial', 'contents' => 'true'],
            ['name' => 'your_brand', 'contents' => 'false'],
            ['name' => 'branded_content', 'contents' => 'true'],
        ]);
    }
});

test('video input errors identify the invalid field', function (array $input, string $field): void {
    expect(fn (): UploadVideoData => UploadVideoData::fromArray($input + ['user' => 'profile', 'platform' => ['instagram'], 'video' => __FILE__]))
        ->toThrow(InvalidArgumentException::class, $field);
})->with([
    [['common' => false], 'common'],
    [['options' => 1], 'options'],
    [['thumbnail' => 'missing-thumbnail.jpg'], 'thumbnail'],
    [['async_upload' => []], 'async_upload'],
]);

test('YouTube rejects malformed translations and subtitle sources', function (): void {
    expect(fn (): YouTubeOptions => YouTubeOptions::fromArray(['youtube_localizations' => '{']))->toThrow(InvalidArgumentException::class, 'youtube_localizations')
        ->and(fn (): YouTubeOptions => YouTubeOptions::fromArray(['youtube_brand_partner' => []]))->toThrow(InvalidArgumentException::class, 'youtube_brand_partner')
        ->and(fn (): YouTubeOptions => new YouTubeOptions(defaultLanguage: 'en', youtube_localizations: ['es' => ['title' => 1]]))->toThrow(InvalidArgumentException::class, 'youtube_localizations')
        ->and(fn (): YouTubeOptions => new YouTubeOptions(youtube_subtitles: ['es' => new YouTubeSubtitleData('es', __FILE__)]))->toThrow(InvalidArgumentException::class, 'youtube_subtitles')
        ->and(fn (): YouTubeOptions => new YouTubeOptions(youtube_subtitles: ['invalid']))->toThrow(InvalidArgumentException::class, 'youtube_subtitles')
        ->and(fn (): YouTubeOptions => YouTubeOptions::fromArray(['youtube_subtitles' => 'invalid']))->toThrow(InvalidArgumentException::class, 'youtube_subtitles')
        ->and(fn (): YouTubeSubtitleData => YouTubeSubtitleData::fromArray(['language' => 'en', 'name' => []]))->toThrow(InvalidArgumentException::class, 'name')
        ->and(fn (): YouTubeSubtitleData => YouTubeSubtitleData::fromArray(['language' => 'en', 'file' => []]))->toThrow(InvalidArgumentException::class, 'file')
        ->and(fn (): YouTubeSubtitleData => new YouTubeSubtitleData('en', url: ' '))->toThrow(InvalidArgumentException::class, 'Provide exactly one YouTube subtitle file or url.')
        ->and(YouTubeSubtitleData::fromArray(['language' => 'en', 'file' => __FILE__, 'url' => ' '])->file)->toBe(__FILE__)
        ->and(YouTubeSubtitleData::fromArray(['language' => 'en', 'file' => '', 'url' => 'https://example.com/en.vtt'])->url)->toBe('https://example.com/en.vtt')
        ->and(fn (): YouTubeOptions => new YouTubeOptions(defaultLanguage: 'en', youtube_localizations: ['Español' => ['title' => str_repeat('é', 101), 'description' => str_repeat('é', 3000)]]))->not->toThrow(InvalidArgumentException::class);
});

test('malformed YouTube subtitle and TikTok options are rejected', function (): void {
    expect(fn (): YouTubeOptions => YouTubeOptions::fromArray(['youtube_localizations' => '{"es":{"title":"Hola"}}']))->not->toThrow(InvalidArgumentException::class)
        ->and(fn (): YouTubeSubtitleData => new YouTubeSubtitleData('en', __FILE__, url: 'https://example.org/en.srt'))->toThrow(InvalidArgumentException::class, 'exactly one')
        ->and(fn (): TikTokOptions => TikTokOptions::fromArray(['disclose_commercial' => 'true']))->not->toThrow(InvalidArgumentException::class)
        ->and(fn (): TikTokOptions => new TikTokOptions(tiktok_cover_image: 'https://example.org/c.jpg'))->toThrow(InvalidArgumentException::class, 'URLs must use tiktok_cover_image_url instead of tiktok_cover_image.')
        ->and(fn (): TikTokOptions => TikTokOptions::fromArray(['cover_timestamp' => '1.5']))->toThrow(InvalidArgumentException::class, 'cover_timestamp must be an integer.');
});

test('a blank list field is treated as omitted', function (): void {
    expect(YouTubeOptions::fromArray(['tags' => ''])->tags)->toBe([]);
});
