<?php

declare(strict_types=1);
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Data\Platforms\FacebookOptions;
use Softgeng\UploadPost\Data\Platforms\InstagramOptions;
use Softgeng\UploadPost\Data\Platforms\LinkedInOptions;
use Softgeng\UploadPost\Data\Platforms\ThreadsOptions;
use Softgeng\UploadPost\Data\Platforms\TikTokOptions;
use Softgeng\UploadPost\Data\Platforms\XOptions;
use Softgeng\UploadPost\Data\Platforms\YouTubeOptions;
use Softgeng\UploadPost\Data\UploadDocumentData;
use Softgeng\UploadPost\Data\UploadPhotosData;
use Softgeng\UploadPost\Data\UploadTextData;
use Softgeng\UploadPost\Data\UploadVideoData;
use Softgeng\UploadPost\Data\YouTubeSubtitleData;
use Softgeng\UploadPost\Enums\FacebookMediaType;
use Softgeng\UploadPost\Enums\FacebookVideoState;
use Softgeng\UploadPost\Enums\InstagramMediaType;
use Softgeng\UploadPost\Enums\InstagramShareMode;
use Softgeng\UploadPost\Enums\LinkedInVisibility;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\TikTokPostMode;
use Softgeng\UploadPost\Enums\TikTokPrivacyLevel;
use Softgeng\UploadPost\Enums\XReplySettings;
use Softgeng\UploadPost\Enums\YouTubeLicense;
use Softgeng\UploadPost\Enums\YouTubePrivacyStatus;
use Softgeng\UploadPost\Support\MultipartPayload;

test('repeated fields reject nested arrays but JSON fields preserve them', function (): void {
    $nested = ['first', ['second']];
    expect(fn (): MultipartPayload => (new MultipartPayload)->field('tags[]', $nested))->toThrow(InvalidArgumentException::class, 'tags[]')
        ->and((new MultipartPayload)->json('metadata', $nested)->all()[0]['contents'])->toBe('["first",["second"]]');
});

test('mixed uploads send the shared disclosure once', function (): void {
    $common = CommonUploadData::fromArray(['user' => 'profile', 'platform' => ['x', 'facebook'], 'paid_partnership' => 'off']);
    foreach (['addForVideoTo', 'addForPhotosTo', 'addForTextTo'] as $method) {
        $parts = $common->$method(new MultipartPayload)->all();
        expect(array_column(array_filter($parts, fn (array $part): bool => $part['name'] === 'paid_partnership'), 'contents'))->toBe(['false']);
    }
});

test('multipart payload converts arrays booleans and enums', function (): void {
    $parts = (new MultipartPayload)
        ->field('platform[]', [Platform::TikTok, Platform::YouTube])
        ->field('async_upload', true)
        ->field('empty', null)
        ->all();

    expect($parts)->toHaveCount(3)
        ->and($parts[0]['contents'])->toBe('tiktok')
        ->and($parts[1]['contents'])->toBe('youtube')
        ->and($parts[2]['contents'])->toBe('true');
});

test('upload text only includes options for selected platforms', function (): void {
    $parts = (new UploadTextData(
        common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Hello'),
        options: new PlatformOptions(
            x: new XOptions(quote_tweet_id: 'tweet-123'),
        ),
    ))->toMultipart()->all();

    $names = array_column($parts, 'name');

    expect($names)
        ->toContain('quote_tweet_id')
        ->not->toContain('facebook_page_id');
});

test('upload text keeps options for selected platforms', function (): void {
    $parts = (new UploadTextData(
        common: new CommonUploadData(user: 'profile', platform: [Platform::Facebook], title: 'Hello'),
        options: new PlatformOptions(
            facebook: new FacebookOptions(facebook_page_id: 'facebook-page'),
        ),
    ))->toMultipart()->all();

    $names = array_column($parts, 'name');

    expect($names)
        ->toContain('facebook_page_id')
        ->not->toContain('quote_tweet_id');
});

test('upload video builds node-compatible multipart fields for selected platforms', function (): void {
    $parts = (new UploadVideoData(
        video: 'https://example.com/video.mp4',
        common: new CommonUploadData(user: 'profile', platform: [Platform::TikTok, Platform::YouTube], title: 'Video'),
        options: new PlatformOptions(
            tiktok: new TikTokOptions(disable_comment: true),
            youtube: new YouTubeOptions(tags: ['sdk']),
        ),
    ))->toMultipart()->all();

    $names = array_column($parts, 'name');
    $contents = array_column($parts, 'contents', 'name');

    expect($contents['video'])->toBe('https://example.com/video.mp4')
        ->and($names)->toContain('platform[]', 'disable_comment', 'tags[]')
        ->and($names)->not->toContain('facebook_page_id');
});

test('upload photos builds node-compatible multipart fields for selected platforms', function (): void {
    $parts = (new UploadPhotosData(
        photos: ['https://example.com/photo.jpg'],
        common: new CommonUploadData(user: 'profile', platform: [Platform::Instagram], title: 'Photos'),
        options: new PlatformOptions(
            instagram: new InstagramOptions(media_type: InstagramMediaType::Image),
        ),
    ))->toMultipart()->all();

    $names = array_column($parts, 'name');
    $contents = array_column($parts, 'contents', 'name');

    expect($contents['photos[]'])->toBe('https://example.com/photo.jpg')
        ->and($names)->toContain('platform[]', 'media_type')
        ->and($names)->not->toContain('quote_tweet_id');
});

test('upload document sends selected linkedin multipart fields', function (): void {
    $parts = (new UploadDocumentData(
        document: 'https://example.com/deck.pdf',
        user: 'profile',
        title: 'Document',
        platform: ['linkedin'],
        options: new PlatformOptions(
            linkedin: new LinkedInOptions(visibility: LinkedInVisibility::Public, linkedin_first_comment: 'LinkedIn first comment'),
        ),
        first_comment: 'General first comment',
    ))->toMultipart()->all();

    $contents = array_column($parts, 'contents', 'name');

    expect($contents['document'])->toBe('https://example.com/deck.pdf')
        ->and($contents['platform[]'])->toBe('linkedin')
        ->and($contents['visibility'])->toBe('PUBLIC')
        ->and($contents['first_comment'])->toBe('General first comment')
        ->and($contents['linkedin_first_comment'])->toBe('LinkedIn first comment')
        ->and($contents)->not->toHaveKey('facebook_page_id');
});

test('linkedin thumbnails are limited to video uploads', function (): void {
    $photoParts = (new UploadPhotosData(
        photos: [__FILE__],
        common: new CommonUploadData(user: 'profile', platform: [Platform::LinkedIn], title: 'Photo', thumbnail: __FILE__, thumbnail_url: 'https://example.com/thumb.jpg'),
    ))->toMultipart()->all();

    $documentParts = (new UploadDocumentData(
        document: __FILE__,
        user: 'profile',
        title: 'Document',
        platform: ['linkedin'],
    ))->toMultipart()->all();

    expect(array_column($photoParts, 'name'))->not->toContain('thumbnail', 'thumbnail_url')
        ->and(array_column($documentParts, 'name'))->not->toContain('thumbnail', 'thumbnail_url');
});

test('video options include selected platform-specific fields', function (): void {
    $parts = (new UploadVideoData(
        video: 'https://example.com/video.mp4',
        common: new CommonUploadData(
            user: 'profile',
            platform: [
                Platform::TikTok,
                Platform::Instagram,
                Platform::YouTube,
                Platform::LinkedIn,
                Platform::Facebook,
                Platform::X,
                Platform::Threads,
            ],
            title: 'Video',
            thumbnail: 'https://example.com/youtube-thumbnail.jpg',
            thumbnail_url: 'https://example.com/thumb.jpg',
        ),
        options: new PlatformOptions(
            tiktok: new TikTokOptions(
                disable_comment: true,
                privacy_level: TikTokPrivacyLevel::PublicToEveryone,
                disable_duet: true,
                disable_stitch: true,
                cover_timestamp: 3,
                is_aigc: true,
                post_mode: TikTokPostMode::DirectPost,
            ),
            instagram: new InstagramOptions(
                media_type: InstagramMediaType::Reels,
                collaborators: 'user',
                user_tags: 'tag',
                location_id: 'location',
                share_mode: InstagramShareMode::Custom,
                share_to_feed: true,
                cover_url: 'https://example.com/cover.jpg',
                cover_image: new SplFileInfo(__FILE__),
                audio_name: 'audio',
                thumb_offset: '1',
            ),
            youtube: new YouTubeOptions(
                tags: ['sdk'],
                categoryId: '22',
                privacyStatus: YouTubePrivacyStatus::Public,
                embeddable: true,
                license: YouTubeLicense::YouTube,
                publicStatsViewable: true,
                selfDeclaredMadeForKids: false,
                containsSyntheticMedia: true,
                defaultLanguage: 'en',
                defaultAudioLanguage: 'en',
                allowedCountries: 'US',
                hasPaidProductPlacement: true,
                recordingDate: '2026-01-01',
                youtube_playlist_id: 'playlist-123',
                youtube_subtitles: [new YouTubeSubtitleData(language: 'en', file: __FILE__)],
            ),
            linkedin: new LinkedInOptions(
                visibility: LinkedInVisibility::Public,
                target_linkedin_page_id: 'linkedin-page',
                linkedin_subtitles_url: 'https://example.com/linkedin-subtitles.srt',
                linkedin_subtitles_text: '1\n00:00:00,000 --> 00:00:01,000\nHello',
            ),
            facebook: new FacebookOptions(
                facebook_page_id: 'facebook-page',
                video_state: FacebookVideoState::Published,
                facebook_media_type: FacebookMediaType::Reels,
            ),
            x: new XOptions(
                reply_settings: XReplySettings::Following,
                nullcast: true,
                geo_place_id: 'geo',
                for_super_followers_only: true,
                community_id: 'community',
                share_with_followers: true,
                direct_message_deep_link: 'https://x.example.com/dm',
                x_long_text_as_post: true,
                tagged_user_ids: ['user-1'],
                reply_to_id: 'tweet-123',
                exclude_reply_user_ids: ['user-2'],
                x_thread_image_layout: 'grid',
            ),
            threads: new ThreadsOptions(
                threads_long_text_as_post: true,
                threads_thread_media_layout: 'carousel',
                threads_topic_tag: 'php',
            ),
        ),
    ))->toMultipart()->all();

    $names = array_column($parts, 'name');
    $contents = array_column($parts, 'contents', 'name');
    $filenames = array_column($parts, 'filename', 'name');

    expect($names)->toContain(
        'privacy_level',
        'share_mode',
        'cover_url',
        'cover_image',
        'thumbnail',
        'linkedin_subtitles_url',
        'linkedin_subtitles_text',
        'youtube_playlist_id',
        'youtube_subtitle_file_0',
        'visibility',
        'facebook_page_id',
        'tagged_user_ids[]',
        'reply_to_id',
        'exclude_reply_user_ids[]',
        'threads_topic_tag',
    )->and($contents['thumbnail'])->toBe('https://example.com/youtube-thumbnail.jpg')
        ->and($filenames['cover_image'])->toBe(basename(__FILE__))
        ->and($names)->not->toContain(
            'quote_tweet_id',
            'x_thread_image_layout',
            'threads_long_text_as_post',
            'threads_thread_media_layout',
        );
});

test('photo options include selected platform-specific fields', function (): void {
    $parts = (new UploadPhotosData(
        photos: ['https://example.com/photo.jpg'],
        common: new CommonUploadData(
            user: 'profile',
            platform: [
                Platform::TikTok,
                Platform::Instagram,
                Platform::LinkedIn,
                Platform::Facebook,
                Platform::X,
                Platform::Threads,
            ],
            title: 'Photos',
        ),
        options: new PlatformOptions(
            tiktok: new TikTokOptions(
                privacy_level: TikTokPrivacyLevel::SelfOnly,
                post_mode: TikTokPostMode::MediaUpload,
                auto_add_music: true,
                photo_cover_index: 1,
            ),
            instagram: new InstagramOptions(media_type: InstagramMediaType::Image),
            linkedin: new LinkedInOptions(visibility: LinkedInVisibility::Public),
            facebook: new FacebookOptions(
                facebook_page_id: 'facebook-page',
                facebook_media_type: FacebookMediaType::Posts,
            ),
            x: new XOptions(
                reply_settings: XReplySettings::Everyone,
                tagged_user_ids: ['user-1'],
                reply_to_id: 'tweet-123',
                exclude_reply_user_ids: ['user-2'],
                x_thread_image_layout: '4',
            ),
            threads: new ThreadsOptions(
                threads_long_text_as_post: true,
                threads_thread_media_layout: '5,5',
                threads_topic_tag: 'php',
            ),
        ),
    ))->toMultipart()->all();

    $names = array_column($parts, 'name');
    $contents = array_column($parts, 'contents', 'name');

    expect($names)->toContain(
        'privacy_level',
        'post_mode',
        'auto_add_music',
        'media_type',
        'visibility',
        'facebook_page_id',
        'facebook_media_type',
        'tagged_user_ids[]',
        'reply_to_id',
        'exclude_reply_user_ids[]',
        'x_thread_image_layout',
        'threads_thread_media_layout',
        'threads_topic_tag',
    )->and($contents['privacy_level'])->toBe('SELF_ONLY')
        ->and($contents['post_mode'])->toBe('MEDIA_UPLOAD')
        ->and($contents['facebook_media_type'])->toBe('POSTS')
        ->and($names)->not->toContain('reply_settings', 'quote_tweet_id', 'threads_long_text_as_post');
});

test('text options include selected platform-specific fields', function (): void {
    $parts = (new UploadTextData(
        common: new CommonUploadData(
            user: 'profile',
            platform: [Platform::LinkedIn, Platform::Facebook, Platform::X, Platform::Threads],
            title: 'Text',
        ),
        link_url: 'https://example.com',
        options: new PlatformOptions(
            linkedin: new LinkedInOptions(visibility: LinkedInVisibility::Public),
            facebook: new FacebookOptions(facebook_link_url: 'https://facebook.example.com'),
            x: new XOptions(
                reply_to_id: 'tweet-123',
                exclude_reply_user_ids: ['user-2'],
                poll_options: ['yes', 'no'],
                poll_duration: 60,
                poll_reply_settings: XReplySettings::Following,
            ),
            threads: new ThreadsOptions(
                threads_long_text_as_post: true,
                threads_thread_media_layout: '5,5',
                threads_topic_tag: 'php',
            ),
        ),
    ))->toMultipart()->all();

    $names = array_column($parts, 'name');

    expect($names)->toContain(
        'linkedin_link_url',
        'facebook_link_url',
        'poll_options[]',
        'reply_to_id',
        'exclude_reply_user_ids[]',
        'threads_long_text_as_post',
        'threads_topic_tag',
    )
        ->and($names)->not->toContain('visibility', 'threads_thread_media_layout');
});

test('common upload fields include request id', function (): void {
    $payload = new MultipartPayload;

    (new CommonUploadData(
        user: 'profile',
        platform: [Platform::LinkedIn],
        request_id: 'request-123',
    ))->addForTextTo($payload);

    $contents = array_column($payload->all(), 'contents', 'name');

    expect($contents['request_id'])->toBe('request-123');
});

test('common upload fields are scoped to the endpoint and selected platforms', function (): void {
    $textPayload = new MultipartPayload;
    (new CommonUploadData(
        user: 'profile',
        platform: [Platform::X],
        title: 'Post',
        first_comment: 'General comment',
    ))->addForTextTo($textPayload);
    $options = new PlatformOptions(
        youtube: new YouTubeOptions(youtube_title: 'YouTube post', youtube_description: 'YouTube description', youtube_first_comment: 'YouTube comment'),
        x: new XOptions(x_title: 'X post', x_first_comment: 'X comment'),
    );
    $options->addForText($textPayload, [Platform::X]);

    $textNames = array_column($textPayload->all(), 'name');

    expect($textNames)->toContain('first_comment', 'x_title', 'x_first_comment')
        ->not->toContain('youtube_title', 'youtube_first_comment');

    $photoPayload = new MultipartPayload;
    (new CommonUploadData(
        user: 'profile',
        platform: [Platform::YouTube],
        title: 'Post',
        first_comment: 'General comment',
    ))->addForPhotosTo($photoPayload);
    $options->addForPhotos($photoPayload, [Platform::YouTube]);

    $photoNames = array_column($photoPayload->all(), 'name');

    expect($photoNames)->not->toContain(
        'first_comment',
        'youtube_title',
        'youtube_description',
        'youtube_first_comment',
    );
});

test('facebook photo descriptions are included for Facebook uploads', function (): void {
    $payload = new MultipartPayload;

    (new CommonUploadData(
        user: 'profile',
        platform: [Platform::Facebook],
        title: 'Photo',
    ))->addForPhotosTo($payload);
    (new PlatformOptions(facebook: new FacebookOptions(facebook_description: 'Facebook photo description')))->addForPhotos($payload, [Platform::Facebook]);

    expect(array_column($payload->all(), 'contents', 'name')['facebook_description'])
        ->toBe('Facebook photo description');
});

test('TikTok video and photo uploads include generic and TikTok-specific first comments', function (): void {
    $input = [
        'user' => 'profile',
        'platform' => ['tiktok'],
        'first_comment' => 'Generic TikTok comment',
        'tiktok_first_comment' => 'TikTok-specific comment',
    ];
    $data = CommonUploadData::fromArray(array_diff_key($input, ['tiktok_first_comment' => true]));
    $options = PlatformOptions::fromArray(['tiktok' => ['tiktok_first_comment' => $input['tiktok_first_comment']]]);

    $videoPayload = new MultipartPayload;
    $data->addForVideoTo($videoPayload);
    $options->addForVideo($videoPayload, $data->platform);
    $photoPayload = new MultipartPayload;
    $data->addForPhotosTo($photoPayload);
    $options->addForPhotos($photoPayload, $data->platform);

    expect($options->tiktok->tiktok_first_comment)->toBe('TikTok-specific comment')
        ->and($data->toArray() + $options->tiktok->toArray())->toBe([
            'user' => 'profile',
            'platform' => ['tiktok'],
            'first_comment' => 'Generic TikTok comment',
            'tiktok_first_comment' => 'TikTok-specific comment',
        ])
        ->and(array_column($videoPayload->all(), 'contents', 'name'))->toMatchArray([
            'first_comment' => 'Generic TikTok comment',
            'tiktok_first_comment' => 'TikTok-specific comment',
        ])
        ->and(array_column($photoPayload->all(), 'contents', 'name'))->toMatchArray([
            'first_comment' => 'Generic TikTok comment',
            'tiktok_first_comment' => 'TikTok-specific comment',
        ]);
});

test('explicit platform options serialize only for their documented platform and upload type', function (): void {
    $parts = (new UploadVideoData(
        video: __FILE__,
        common: new CommonUploadData(
            user: 'profile',
            platform: [Platform::TikTok, Platform::X],
            title: 'Video',
            external_id: 'post-123',
            is_ai_generated: true,
        ),
        options: new PlatformOptions(
            tiktok: new TikTokOptions(
                tiktok_location_id: 'location-456',
                tiktok_location_name: 'Lekki Conservation Centre',
                tiktok_music_id: 'music-123',
            ),
            x: new XOptions(x_paid_partnership: true),
        ),
    ))->toMultipart()->all();

    $contents = array_column($parts, 'contents', 'name');

    expect($contents['external_id'])->toBe('post-123')
        ->and($contents['is_ai_generated'])->toBe('true')
        ->and($contents['tiktok_music_id'])->toBe('music-123')
        ->and($contents['tiktok_location_id'])->toBe('location-456')
        ->and($contents['x_paid_partnership'])->toBe('true')
        ->and($contents)->not->toHaveKey('tiktok_music_start')
        ->and($contents)->not->toHaveKey('instagram_alt_text');
});

test('empty platform option values are omitted from multipart payloads', function (): void {
    $parts = (new UploadVideoData(
        video: __FILE__,
        common: new CommonUploadData(
            user: 'profile',
            platform: [Platform::TikTok],
            title: 'Video',
        ),
        options: new PlatformOptions(tiktok: new TikTokOptions(tiktok_location_id: '')),
    ))->toMultipart()->all();

    expect(array_column($parts, 'name'))->not->toContain('tiktok_location_id');
});

test('TikTok cover images are uploaded as multipart media', function (): void {
    $parts = (new UploadVideoData(
        video: __FILE__,
        common: new CommonUploadData(
            user: 'profile',
            platform: [Platform::TikTok],
            title: 'Video',
        ),
        options: new PlatformOptions(tiktok: new TikTokOptions(tiktok_cover_image: __FILE__)),
    ))->toMultipart()->all();

    $cover = collect($parts)->firstWhere('name', 'tiktok_cover_image');

    expect($cover['filename'])->toBe(basename(__FILE__))
        ->and(is_resource($cover['contents']))->toBeTrue();
});

test('X video uploads support inline subtitles', function (): void {
    $parts = (new UploadVideoData(
        video: __FILE__,
        common: new CommonUploadData(
            user: 'profile',
            platform: [Platform::X],
            title: 'Video',
        ),
        options: new PlatformOptions(
            x: new XOptions(
                x_subtitles: "1\n00:00:00,000 --> 00:00:01,000\nHello",
                x_subtitles_language: 'en',
                x_subtitles_name: 'English',
            ),
        ),
    ))->toMultipart()->all();

    expect(array_column($parts, 'contents', 'name'))->toMatchArray([
        'x_subtitles' => "1\n00:00:00,000 --> 00:00:01,000\nHello",
        'x_subtitles_language' => 'en',
        'x_subtitles_name' => 'English',
    ]);
});

test('explicit platform options preserve documented list, JSON, and media encodings', function (): void {
    $photoParts = (new UploadPhotosData(
        photos: [__FILE__],
        common: new CommonUploadData(
            user: 'profile',
            platform: [Platform::Instagram, Platform::Facebook, Platform::Threads],
            title: 'Photos',
        ),
        options: new PlatformOptions(
            instagram: new InstagramOptions(instagram_alt_text: ['Instagram image']),
            facebook: new FacebookOptions(
                facebook_alt_text: ['Facebook image'],
                facebook_targeting: ['countries' => ['NG']],
                facebook_feed_targeting: ['interests' => ['technology']],
            ),
            threads: new ThreadsOptions(threads_alt_text: ['Threads image']),
        ),
    ))->toMultipart()->all();

    $photoContents = array_column($photoParts, 'contents', 'name');
    expect($photoContents['instagram_alt_text'])->toBe('["Instagram image"]')
        ->and($photoContents['facebook_targeting'])->toBe('{"countries":["NG"]}')
        ->and($photoContents['facebook_feed_targeting'])->toBe('{"interests":["technology"]}')
        ->and($photoContents['facebook_alt_text'])->toBe('["Facebook image"]')
        ->and($photoContents['threads_alt_text'])->toBe('["Threads image"]');

    $textParts = (new UploadTextData(
        common: new CommonUploadData(
            user: 'profile',
            platform: [Platform::Facebook, Platform::X],
            title: 'Article',
        ),
        link_url: 'https://example.com/article',
        options: new PlatformOptions(
            facebook: new FacebookOptions(
                facebook_call_to_action: ['type' => 'SHOP_NOW'],
                facebook_child_attachments: [['link' => 'https://example.com']],
            ),
            x: new XOptions(
                x_article_title: 'Long-form article',
                x_article_cover_media: __FILE__,
            ),
        ),
    ))->toMultipart()->all();

    $textContents = array_column($textParts, 'contents', 'name');
    $articleCover = collect($textParts)->firstWhere('name', 'x_article_cover_media');

    expect($textContents['facebook_call_to_action'])->toBe('{"type":"SHOP_NOW"}')
        ->and($textContents['facebook_child_attachments'])->toBe('[{"link":"https:\/\/example.com"}]')
        ->and($articleCover['filename'])->toBe(basename(__FILE__));
});

test('document uploads preserve the explicit LinkedIn destination', function (): void {
    $parts = UploadDocumentData::fromArray([
        'user' => 'profile',
        'title' => 'Deck',
        'document' => 'https://example.com/deck.pdf',
        'platform' => ['linkedin'],
    ])->toMultipart()->all();

    expect(collect($parts)->where('name', 'platform[]')->pluck('contents')->all())->toBe(['linkedin']);
});

test('grouped options preserve overrides across array round trips', function (): void {
    $options = PlatformOptions::fromArray([
        'youtube' => ['youtube_title' => 'Video', 'embeddable' => 'false'],
        'linkedin' => ['linkedin_first_comment' => 'Read more'],
    ]);
    expect($options->youtube->embeddable)->toBeFalse()
        ->and($options->x)->toBeNull()
        ->and(PlatformOptions::fromArray($options->toArray()))->toEqual($options);
});

test('upload destination aliases are rejected even alongside platform', function (string $alias): void {
    $data = ['user' => 'profile', 'title' => 'Deck', 'platform' => ['linkedin'], $alias => ['x']];
    expect(fn (): CommonUploadData => CommonUploadData::fromArray($data))->toThrow(InvalidArgumentException::class, $alias)
        ->and(fn (): UploadDocumentData => UploadDocumentData::fromArray($data + ['document' => __FILE__]))->toThrow(InvalidArgumentException::class, $alias);
})->with(['platforms', 'platform[]']);

test('blank schedules are omitted for immediate publishing', function (): void {
    $data = ['user' => 'profile', 'title' => 'Deck', 'platform' => ['linkedin'], 'scheduled_date' => " \t "];
    foreach ([UploadTextData::fromArray($data), UploadDocumentData::fromArray($data + ['document' => __FILE__])] as $upload) {
        expect(array_column($upload->toMultipart()->all(), 'name'))->not->toContain('scheduled_date');
    }
});

test('destinations are required but platform overrides are optional', function (): void {
    $common = new CommonUploadData(user: 'profile', platform: ['youtube', 'x'], title: 'Video');
    $video = new UploadVideoData(video: __FILE__, common: $common);
    expect(collect($video->toMultipart()->all())->where('name', 'platform[]')->pluck('contents')->all())->toBe(['youtube', 'x'])
        ->and(fn (): UploadVideoData => new UploadVideoData(video: __FILE__, common: $common, options: new PlatformOptions(tiktok: new TikTokOptions(disable_comment: false))))
        ->toThrow(InvalidArgumentException::class, 'tiktok')
        ->and(fn (): UploadDocumentData => UploadDocumentData::fromArray(['document' => __FILE__, 'title' => 'Deck', 'user' => 'profile']))
        ->toThrow(InvalidArgumentException::class, 'platform');
});

test('invalid option groups never silently drop settings', function (array $options, string $field): void {
    expect(fn (): UploadVideoData => UploadVideoData::fromArray(['user' => 'profile', 'platform' => ['youtube'], 'title' => 'Video', 'video' => __FILE__, 'options' => $options]))
        ->toThrow(InvalidArgumentException::class, $field);
})->with([
    [['youtube' => ['youtube_title' => 'Title'], 'privacyStatus' => 'private'], 'privacyStatus'],
    [['youtube' => ['x_title' => 'Title']], 'x_title'],
    [['unknown' => []], 'unknown'],
    [['x' => ['x_paid_partnership' => false]], 'x'],
]);

test('X accepts thumbnail files and Facebook requires VIDEO for thumbnail URLs', function (): void {
    $video = UploadVideoData::fromArray(['video' => __FILE__, 'user' => 'profile', 'platform' => ['x'], 'thumbnail' => __FILE__]);
    expect(array_column($video->toMultipart()->all(), 'filename', 'name')['thumbnail'])->toBe(basename(__FILE__));
    $common = new CommonUploadData(user: 'profile', platform: ['facebook'], thumbnail_url: 'https://example.com/thumb.jpg');
    $request = fn (FacebookMediaType $type): UploadVideoData => new UploadVideoData(video: __FILE__, common: $common, options: new PlatformOptions(facebook: new FacebookOptions(facebook_media_type: $type)));
    expect(fn (): UploadVideoData => $request(FacebookMediaType::Reels))->toThrow(InvalidArgumentException::class, 'thumbnail_url')
        ->and(array_column($request(FacebookMediaType::Video)->toMultipart()->all(), 'contents', 'name')['thumbnail_url'])->toBe($common->thumbnail_url);
});

test('video uploads send the thumbnail URL exactly once', function (array $platforms): void {
    $parts = (new UploadVideoData(
        video: 'https://example.com/video.mp4',
        common: new CommonUploadData(user: 'profile', platform: $platforms, title: 'Hello', thumbnail_url: 'https://example.com/cover.jpg'),
    ))->toMultipart()->all();

    expect(collect($parts)->where('name', 'thumbnail_url')->pluck('contents')->all())
        ->toBe(['https://example.com/cover.jpg']);
})->with([
    'X only' => [[Platform::X]],
    'YouTube and LinkedIn' => [[Platform::YouTube, Platform::LinkedIn]],
]);

test('Facebook uploads preserve audience restrictions separately from feed targeting', function (string $upload): void {
    $common = new CommonUploadData(user: 'profile', platform: [Platform::Facebook], title: 'Hello');
    $options = new PlatformOptions(
        facebook: new FacebookOptions(
            facebook_targeting: ['geo_locations' => ['countries' => ['NG']]],
            facebook_feed_targeting: ['age_min' => 21],
        ),
    );
    $request = match ($upload) {
        'text' => new UploadTextData(common: $common, options: $options),
        'video' => new UploadVideoData(video: 'https://example.com/video.mp4', common: $common, options: $options),
        'photos' => new UploadPhotosData(photos: ['https://example.com/image.jpg'], common: $common, options: $options),
    };

    expect(array_column($request->toMultipart()->all(), 'contents', 'name'))->toMatchArray([
        'facebook_targeting' => '{"geo_locations":{"countries":["NG"]}}',
        'facebook_feed_targeting' => '{"age_min":21}',
    ]);
})->with(['text', 'video', 'photos']);

test('grouped platform options reject scalar values', function (): void {
    expect(fn (): PlatformOptions => PlatformOptions::fromArray(['linkedin' => false]))
        ->toThrow(InvalidArgumentException::class, 'Invalid linkedin options.');
});

test('Instagram retains Reel controls for a single video on the photos endpoint', function (): void {
    $parts = (new UploadPhotosData(
        photos: ['https://example.com/reel.mp4'],
        common: new CommonUploadData(user: 'profile', platform: [Platform::Instagram]),
        options: new PlatformOptions(
            instagram: new InstagramOptions(
                share_to_feed: false,
                audio_name: 'Original',
                thumb_offset: '0',
            ),
        ),
    ))->toMultipart()->all();

    expect(array_column($parts, 'contents', 'name'))->toMatchArray([
        'share_to_feed' => 'false',
        'thumb_offset' => '0',
        'audio_name' => 'Original',
    ]);
});

test('Facebook targeting requires objects and excludes Stories', function (string $field): void {
    $target = ['geo_locations' => ['countries' => ['GB']]];
    $json = '{"geo_locations":{"countries":["GB"]}}';
    expect(FacebookOptions::fromArray([$field => $json])->toArray())->toBe([$field => $target]);
    foreach (['{', 'null', '[1]', false, ['GB']] as $invalid) {
        expect(fn (): FacebookOptions => FacebookOptions::fromArray([$field => $invalid]))->toThrow(InvalidArgumentException::class, $field);
    }
    expect(fn (): FacebookOptions => new FacebookOptions(...['facebook_media_type' => FacebookMediaType::Stories, $field => $target]))
        ->toThrow(InvalidArgumentException::class, $field);
})->with(['facebook_targeting', 'facebook_feed_targeting']);

test('Instagram rejects incompatible Reel controls', function (): void {
    $trial = InstagramShareMode::TrialReelsShareToFollowersIfLiked;
    expect(fn (): UploadPhotosData => UploadPhotosData::fromArray([
        'user' => 'profile', 'platform' => ['instagram'], 'photos' => ['https://example.com/reel.mp4'],
        'options' => ['instagram' => ['share_mode' => $trial->value]],
    ]))->toThrow(InvalidArgumentException::class, 'share_mode');
    expect(fn (): InstagramOptions => new InstagramOptions(media_type: InstagramMediaType::Stories, share_to_feed: false))
        ->toThrow(InvalidArgumentException::class, 'share_to_feed');
    expect(fn (): InstagramOptions => new InstagramOptions(media_type: InstagramMediaType::Stories, share_mode: $trial))
        ->toThrow(InvalidArgumentException::class, 'share_mode');
    expect(fn (): InstagramOptions => InstagramOptions::fromArray(['share_mode' => $trial->value, 'collaborators' => 'alice']))
        ->toThrow(InvalidArgumentException::class, 'collaborators');
    expect(fn (): InstagramOptions => InstagramOptions::fromArray(['share_mode' => 'TRIAL_REELS_DONT_SHARE_TO_FOLLOWERS', 'share_to_feed' => true]))
        ->toThrow(InvalidArgumentException::class, 'share_to_feed');
});

test('Instagram recognizes a local MP4 without an extension', function (): void {
    $path = tempnam(sys_get_temp_dir(), 'reel');
    try {
        file_put_contents($path, pack('N', 24).'ftypisom'.pack('N', 512).'isommp42');
        $parts = UploadPhotosData::fromArray([
            'user' => 'profile', 'platform' => ['instagram'], 'photos' => [new SplFileInfo($path)],
            'options' => ['instagram' => ['share_to_feed' => false]],
        ])->toMultipart()->all();
        expect(array_column($parts, 'contents', 'name')['share_to_feed'])->toBe('false');
    } finally {
        unset($parts);
        unlink($path);
    }
})->skip(! function_exists('mime_content_type'), 'Requires fileinfo');

test('Instagram scopes Reel controls to a single video', function (array $photos, bool $reel): void {
    $parts = UploadPhotosData::fromArray([
        'user' => 'profile', 'platform' => ['instagram'], 'photos' => $photos,
        'options' => ['instagram' => ['share_to_feed' => false, 'instagram_alt_text' => []]],
    ])->toMultipart()->all();
    expect(in_array('share_to_feed', array_column($parts, 'name'), true))->toBe($reel)
        ->and(array_column($parts, 'name'))->not->toContain('instagram_alt_text');
})->with([
    [['https://example.com/reel.MOV?token=123'], true],
    [['https://example.com/image.jpg?name=reel.mp4'], false],
    [['https://example.com/reel.mp4', 'https://example.com/image.jpg'], false],
]);

test('linkedin document uploads support scheduling', function (): void {
    $scheduledDate = new DateTimeImmutable('+30 days', new DateTimeZone('UTC'));

    $parts = (new UploadDocumentData(
        document: __FILE__,
        user: 'profile',
        title: 'Deck',
        platform: ['linkedin'],
        scheduled_date: $scheduledDate,
        timezone: 'Africa/Lagos',
    ))->toMultipart()->all();

    expect(array_column($parts, 'contents', 'name'))->toMatchArray([
        'scheduled_date' => $scheduledDate->format(DateTimeInterface::ATOM),
        'timezone' => 'Africa/Lagos',
    ]);
});
