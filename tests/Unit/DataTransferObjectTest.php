<?php

declare(strict_types=1);
use Softgeng\UploadPost\Data\AnalyticsQueryData;
use Softgeng\UploadPost\Data\CommentActionData;
use Softgeng\UploadPost\Data\CommentQueryData;
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\CreateCommentData;
use Softgeng\UploadPost\Data\DeleteCommentData;
use Softgeng\UploadPost\Data\GenerateJwtData;
use Softgeng\UploadPost\Data\HistoryQueryData;
use Softgeng\UploadPost\Data\NotificationConfigData;
use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Data\Platforms\FacebookOptions;
use Softgeng\UploadPost\Data\Platforms\InstagramOptions;
use Softgeng\UploadPost\Data\Platforms\LinkedInOptions;
use Softgeng\UploadPost\Data\Platforms\ThreadsOptions;
use Softgeng\UploadPost\Data\Platforms\TikTokOptions;
use Softgeng\UploadPost\Data\Platforms\XOptions;
use Softgeng\UploadPost\Data\Platforms\YouTubeOptions;
use Softgeng\UploadPost\Data\Responses\AudienceResponse;
use Softgeng\UploadPost\Data\Responses\CommentsResponse;
use Softgeng\UploadPost\Data\Responses\FacebookPagePinResponse;
use Softgeng\UploadPost\Data\Responses\FacebookPageSelectionResponse;
use Softgeng\UploadPost\Data\Responses\FacebookPagesResponse;
use Softgeng\UploadPost\Data\Responses\GenericResponse;
use Softgeng\UploadPost\Data\Responses\HistoryResponse;
use Softgeng\UploadPost\Data\Responses\InstagramPublishingLimitResponse;
use Softgeng\UploadPost\Data\Responses\JwtResponse;
use Softgeng\UploadPost\Data\Responses\LinkedInPagePinResponse;
use Softgeng\UploadPost\Data\Responses\LinkedInPageSelectionResponse;
use Softgeng\UploadPost\Data\Responses\LinkedInPagesResponse;
use Softgeng\UploadPost\Data\Responses\ListResponse;
use Softgeng\UploadPost\Data\Responses\MediaResponse;
use Softgeng\UploadPost\Data\Responses\MessageResponse;
use Softgeng\UploadPost\Data\Responses\NotificationConfigResponse;
use Softgeng\UploadPost\Data\Responses\PlatformMetricsResponse;
use Softgeng\UploadPost\Data\Responses\PostAnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\QueueNextSlotResponse;
use Softgeng\UploadPost\Data\Responses\QueuePreviewResponse;
use Softgeng\UploadPost\Data\Responses\QueueSettingsResponse;
use Softgeng\UploadPost\Data\Responses\QueueSlotFullResponse;
use Softgeng\UploadPost\Data\Responses\ScheduledPostResponse;
use Softgeng\UploadPost\Data\Responses\ScheduledPostsResponse;
use Softgeng\UploadPost\Data\Responses\StatusResponse;
use Softgeng\UploadPost\Data\Responses\ThreadsPublishingLimitResponse;
use Softgeng\UploadPost\Data\Responses\TikTokLocationsResponse;
use Softgeng\UploadPost\Data\Responses\TikTokMusicSearchResponse;
use Softgeng\UploadPost\Data\Responses\TikTokPublishingSettingsResponse;
use Softgeng\UploadPost\Data\Responses\TikTokTrendingMusicResponse;
use Softgeng\UploadPost\Data\Responses\TotalImpressionsResponse;
use Softgeng\UploadPost\Data\Responses\UploadResponse;
use Softgeng\UploadPost\Data\Responses\UserPreferencesResponse;
use Softgeng\UploadPost\Data\Responses\UserProfilesResponse;
use Softgeng\UploadPost\Data\Responses\UserResponse;
use Softgeng\UploadPost\Data\Responses\YouTubeThumbnailResponse;
use Softgeng\UploadPost\Data\ScheduledPostsQueryData;
use Softgeng\UploadPost\Data\ThreadsPublishingQuotaData;
use Softgeng\UploadPost\Data\TikTokLocationData;
use Softgeng\UploadPost\Data\TikTokMusicTrackData;
use Softgeng\UploadPost\Data\UploadDocumentData;
use Softgeng\UploadPost\Data\UploadPhotosData;
use Softgeng\UploadPost\Data\UploadTextData;
use Softgeng\UploadPost\Data\UploadVideoData;
use Softgeng\UploadPost\Data\YouTubeSubtitleData;
use Softgeng\UploadPost\Data\YouTubeThumbnailData;
use Softgeng\UploadPost\Enums\BenchmarkCategory;
use Softgeng\UploadPost\Enums\CommentAction;
use Softgeng\UploadPost\Enums\ConnectTheme;
use Softgeng\UploadPost\Enums\FacebookMediaType;
use Softgeng\UploadPost\Enums\FacebookUnpublishedContentType;
use Softgeng\UploadPost\Enums\InstagramMediaType;
use Softgeng\UploadPost\Enums\InstagramShareMode;
use Softgeng\UploadPost\Enums\JwtLanguage;
use Softgeng\UploadPost\Enums\LinkedInPollDuration;
use Softgeng\UploadPost\Enums\LinkedInVisibility;
use Softgeng\UploadPost\Enums\LiveLimitReason;
use Softgeng\UploadPost\Enums\MediaType;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\PostSource;
use Softgeng\UploadPost\Enums\QueueSlotsMode;
use Softgeng\UploadPost\Enums\ScheduledPostType;
use Softgeng\UploadPost\Enums\ThreadsMediaType;
use Softgeng\UploadPost\Enums\TikTokMusicDateRange;
use Softgeng\UploadPost\Enums\TikTokPrivacyLevel;
use Softgeng\UploadPost\Enums\UploadStatus;
use Softgeng\UploadPost\Enums\UserPlan;
use Softgeng\UploadPost\Enums\WebhookEvent;
use Softgeng\UploadPost\Enums\WeekStartDay;
use Softgeng\UploadPost\Enums\XReplySettings;
use Softgeng\UploadPost\Enums\YouTubeLicense;
use Softgeng\UploadPost\Support\MultipartPayload;

test('analytics query data maps platform enums and optional query values', function (): void {
    $query = (new AnalyticsQueryData(
        platforms: [Platform::Instagram, Platform::YouTube],
        page_id: 'page-123',
        page_urn: 'urn:li:page:123',
    ))->toQuery();

    expect($query)->toBe([
        'platforms' => 'instagram,youtube',
        'page_id' => 'page-123',
        'page_urn' => 'urn:li:page:123',
    ]);
});

test('analytics query data serializes the Facebook days filter', function (): void {
    $query = new AnalyticsQueryData(platforms: [Platform::Facebook], days: 30);

    expect($query->toArray()['days'])->toBe(30)
        ->and($query->toQuery()['days'])->toBe('30')
        ->and(AnalyticsQueryData::fromArray(['platforms' => ['facebook'], 'days' => '7'])->days)->toBe(7);
});

test('analytics query data drops empty values and rejects string platforms', function (): void {
    expect((new AnalyticsQueryData)->toQuery())->toBe([])
        ->and(fn (): AnalyticsQueryData => new AnalyticsQueryData(platforms: ['instagram']))
        ->toThrow(InvalidArgumentException::class, 'platforms must contain Platform values.');
});

test('history and scheduled query data serialize documented filters', function (): void {
    expect((new HistoryQueryData)->toQuery())->toBe([
        'page' => '1',
        'limit' => '10',
    ])->and((new HistoryQueryData(
        page: 2,
        limit: 50,
        platform: Platform::X,
        status: 'failed',
        profile_username: 'profile',
        request_id: 'request-123',
        job_id: 'job-123',
        external_id: 'external-123',
        start: '2026-01-01',
        end: '2026-01-31',
    ))->toQuery())->toBe([
        'page' => '2',
        'limit' => '50',
        'platform' => 'x',
        'status' => 'failed',
        'profile_username' => 'profile',
        'request_id' => 'request-123',
        'job_id' => 'job-123',
        'external_id' => 'external-123',
        'start' => '2026-01-01',
        'end' => '2026-01-31',
    ])->and((new ScheduledPostsQueryData(
        profile_username: 'profile',
        from: '2026-01-01T00:00:00Z',
        to: '2026-02-01T00:00:00Z',
        limit: 20,
        offset: 40,
    ))->toQuery())->toBe([
        'profile_username' => 'profile',
        'from' => '2026-01-01T00:00:00Z',
        'to' => '2026-02-01T00:00:00Z',
        'limit' => '20',
        'offset' => '40',
    ]);
});

test('history and scheduled query data normalize arrays and reject invalid pagination', function (): void {
    expect(HistoryQueryData::fromArray([
        'page' => '3',
        'limit' => '50',
        'platform' => 'youtube',
        'profile_username' => 'profile',
    ])->toQuery())->toMatchArray([
        'page' => '3',
        'limit' => '50',
        'platform' => 'youtube',
        'profile_username' => 'profile',
    ])->and(ScheduledPostsQueryData::fromArray([
        'limit' => '10',
        'offset' => '5',
    ])->toQuery())->toBe([
        'limit' => '10',
        'offset' => '5',
    ])->and((new ScheduledPostsQueryData)->toQuery())->toBe([])
        ->and(fn (): HistoryQueryData => new HistoryQueryData(limit: 5))
        ->toThrow(InvalidArgumentException::class, 'limit must be one of 10, 20, 50, or 100.')
        ->and(fn (): HistoryQueryData => new HistoryQueryData(start: '2026-01-01'))
        ->toThrow(InvalidArgumentException::class, 'start and end must be provided together.')
        ->and(fn (): HistoryQueryData => new HistoryQueryData(start: 'yesterday', end: '2026-01-31'))
        ->toThrow(InvalidArgumentException::class, 'start and end must be valid ISO 8601 dates.')
        ->and(fn (): HistoryQueryData => new HistoryQueryData(start: '2026-01-01', end: 'whenever'))
        ->toThrow(InvalidArgumentException::class, 'start and end must be valid ISO 8601 dates.')
        ->and(fn (): HistoryQueryData => HistoryQueryData::fromArray(['platform' => 'pinterest']))
        ->toThrow(InvalidArgumentException::class, 'Unsupported platform: pinterest.')
        ->and((new HistoryQueryData(start: '   ', end: ''))->toQuery())->toBe(['page' => '1', 'limit' => '10'])
        ->and(fn (): AnalyticsQueryData => AnalyticsQueryData::fromArray(['platforms' => ['a' => 'x']]))
        ->toThrow(InvalidArgumentException::class, 'platforms must be a list.');
});

it('rejects malformed filters and switches instead of dropping or truncating them', function (): void {
    expect(fn (): AnalyticsQueryData => AnalyticsQueryData::fromArray(['days' => '3.9']))->toThrow(InvalidArgumentException::class, 'days')
        ->and(fn (): ScheduledPostsQueryData => ScheduledPostsQueryData::fromArray(['profile_username' => []]))->toThrow(InvalidArgumentException::class, 'profile_username')
        ->and(fn (): ScheduledPostsQueryData => ScheduledPostsQueryData::fromArray(['offset' => '2.8']))->toThrow(InvalidArgumentException::class, 'offset')
        ->and(fn (): CommentActionData => CommentActionData::fromArray(['action' => 'hide', 'ban_author' => 'typo']))->toThrow(InvalidArgumentException::class, 'ban_author')
        ->and(fn (): NotificationConfigData => NotificationConfigData::fromArray(['webhook' => 'typo']))->toThrow(InvalidArgumentException::class, 'webhook');
});

it('leaves history identifier content to Upload-Post but requires strings', function (string $field): void {
    $id = str_repeat('Ã©', 201);
    expect(HistoryQueryData::fromArray([$field => $id])->toQuery()[$field])->toBe($id)
        ->and(fn (): HistoryQueryData => HistoryQueryData::fromArray([$field => 123]))->toThrow(InvalidArgumentException::class, $field);
})->with(['request_id', 'job_id', 'external_id']);

it('rejects invalid upload inputs instead of dropping or truncating them', function (): void {
    $data = ['user' => 'john', 'platform' => ['x']];
    foreach (['scheduled_date' => [], 'title' => [], 'first_comment' => [], 'max_posts_per_slot' => '2.8', 'platform' => ['x', []]] as $field => $value) {
        expect(fn (): CommonUploadData => CommonUploadData::fromArray([$field => $value] + $data))->toThrow(InvalidArgumentException::class, $field);
    }
    expect(fn (): UploadPhotosData => UploadPhotosData::fromArray($data + ['photos' => ['https://example.org/a.jpg', []]]))->toThrow(InvalidArgumentException::class, 'photos')
        ->and(fn (): YouTubeOptions => YouTubeOptions::fromArray(['youtube_title' => []]))->toThrow(InvalidArgumentException::class, 'youtube_title')
        ->and(fn (): YouTubeOptions => YouTubeOptions::fromArray(['tags' => ['ok', []]]))->toThrow(InvalidArgumentException::class, 'tags')
        ->and(fn (): FacebookOptions => FacebookOptions::fromArray(['facebook_child_attachments' => ['bad']]))->toThrow(InvalidArgumentException::class, 'facebook_child_attachments')
        ->and(fn (): InstagramOptions => InstagramOptions::fromArray(['cover_image' => []]))->toThrow(InvalidArgumentException::class, 'cover_image')
        ->and(HistoryQueryData::fromArray(['page' => '5'])->page)->toBe(5);
});

test('comment request DTOs serialize documented platform-aware payloads', function (): void {
    expect((new CommentQueryData(
        user: 'profile',
        platform: Platform::Facebook,
        post_url: 'https://www.facebook.com/example/posts/123',
        limit: 50,
        after: 'cursor',
    ))->toQuery())->toBe([
        'platform' => 'facebook',
        'user' => 'profile',
        'post_url' => 'https://www.facebook.com/example/posts/123',
        'limit' => '50',
        'after' => 'cursor',
    ])
        ->and((new CreateCommentData(
            user: 'profile',
            message: 'Nice post',
            platform: Platform::Facebook,
            post_id: 'post_123',
            attachment_url: 'https://example.com/image.jpg',
        ))->toArray())->toBe([
            'platform' => 'facebook',
            'user' => 'profile',
            'message' => 'Nice post',
            'post_id' => 'post_123',
            'attachment_url' => 'https://example.com/image.jpg',
        ])
        ->and((new DeleteCommentData(
            user: 'profile',
            comment_id: 'urn:li:comment:(urn:li:ugcPost:123,456)',
            platform: Platform::LinkedIn,
            post_id: 'urn:li:ugcPost:123',
        ))->toArray())->toBe([
            'platform' => 'linkedin',
            'user' => 'profile',
            'comment_id' => 'urn:li:comment:(urn:li:ugcPost:123,456)',
            'post_id' => 'urn:li:ugcPost:123',
        ])
        ->and((new DeleteCommentData(
            user: 'profile',
            comment_id: 'x-comment-123',
            platform: Platform::X,
        ))->toArray())->toBe([
            'platform' => 'x',
            'user' => 'profile',
            'comment_id' => 'x-comment-123',
        ])
        ->and((new DeleteCommentData(
            user: 'profile',
            comment_id: 'comment-123',
            platform: Platform::X,
        ))->toArray())->toBe([
            'platform' => 'x',
            'user' => 'profile',
            'comment_id' => 'comment-123',
        ])
        ->and((new CommentActionData(
            user: 'profile',
            action: CommentAction::Hide,
            platform: Platform::YouTube,
            comment_id: 'comment_123',
            post_id: 'video_123',
            ban_author: true,
        ))->toArray())->toBe([
            'platform' => 'youtube',
            'user' => 'profile',
            'action' => 'hide',
            'comment_id' => 'comment_123',
            'post_id' => 'video_123',
            'ban_author' => true,
        ]);
});

test('comment request DTOs cover supported platform variants and array factories', function (): void {
    expect((new CommentActionData(
        user: 'profile',
        action: CommentAction::EnableComments,
        platform: Platform::Instagram,
        post_id: 'post_123',
    ))->toArray()['post_id'])->toBe('post_123')
        ->and((new CommentActionData(
            user: 'profile',
            action: CommentAction::Edit,
            platform: Platform::Facebook,
            comment_id: 'comment_123',
            message: 'Updated comment',
        ))->toArray()['message'])->toBe('Updated comment')
        ->and((new CommentActionData(
            user: 'profile',
            action: CommentAction::Approve,
            platform: Platform::Threads,
            comment_id: 'comment_123',
        ))->toArray()['action'])->toBe('approve')
        ->and((new CommentActionData(
            user: 'profile',
            action: CommentAction::Like,
            platform: Platform::TikTok,
            comment_id: 'comment_123',
        ))->toArray()['action'])->toBe('like')
        ->and(fn (): CommentQueryData => CommentQueryData::fromArray(['user' => 123, 'post_id' => '1']))
        ->toThrow(InvalidArgumentException::class, 'user must be a string.')
        ->and(CommentQueryData::fromArray([
            'user' => '123',
            'platform' => Platform::YouTube,
            'post_id' => '456',
            'limit' => '20',
            'after' => '789',
            'comment_id' => '101',
        ])->toQuery())->toBe([
            'platform' => 'youtube',
            'user' => '123',
            'post_id' => '456',
            'limit' => '20',
            'after' => '789',
            'comment_id' => '101',
        ])
        ->and(CreateCommentData::fromArray([
            'user' => '123',
            'message' => '456',
            'platform' => 'facebook',
            'post_url' => 'https://facebook.example/post',
            'attachment_share_url' => 'https://facebook.example/animation.gif',
        ])->toArray())->toBe([
            'platform' => 'facebook',
            'user' => '123',
            'message' => '456',
            'post_url' => 'https://facebook.example/post',
            'attachment_share_url' => 'https://facebook.example/animation.gif',
        ])
        ->and(DeleteCommentData::fromArray([
            'user' => '123',
            'comment_id' => '456',
            'platform' => 'youtube',
        ])->toArray())->toBe([
            'platform' => 'youtube',
            'user' => '123',
            'comment_id' => '456',
        ])
        ->and(CommentActionData::fromArray([
            'user' => '123',
            'action' => 'hide',
            'platform' => 'youtube',
            'comment_id' => '456',
            'post_id' => '789',
            'ban_author' => 'true',
        ])->toArray())->toBe([
            'platform' => 'youtube',
            'user' => '123',
            'action' => 'hide',
            'comment_id' => '456',
            'post_id' => '789',
            'ban_author' => true,
        ]);
});

test('comment request DTOs enforce endpoint target and platform rules', function (): void {
    expect(fn (): CommentQueryData => CommentQueryData::fromArray(['user' => 'profile', 'platform' => 'telegram', 'post_id' => '123']))
        ->toThrow(InvalidArgumentException::class, 'Unsupported platform: telegram.');

    expect((new CreateCommentData(user: 'profile', message: 'Thanks', platform: Platform::Instagram, post_id: '178'))->toArray())
        ->toBe(['platform' => 'instagram', 'user' => 'profile', 'message' => 'Thanks', 'post_id' => '178'])
        ->and(CreateCommentData::fromArray(['user' => 'profile', 'platform' => 'tiktok', 'post_id' => 'v1', 'image_url' => 'https://example.com/a.png'])->toArray())
        ->toBe(['platform' => 'tiktok', 'user' => 'profile', 'post_id' => 'v1', 'image_url' => 'https://example.com/a.png'])
        ->and(CreateCommentData::fromArray(['user' => 'profile', 'message' => 'Hi', 'platform' => 'linkedin', 'post_id' => 'urn:li:share:1', 'target_linkedin_page_id' => 'personal'])->toArray())
        ->toHaveKey('target_linkedin_page_id', 'personal')
        ->and(fn (): CreateCommentData => new CreateCommentData(user: 'profile', platform: Platform::TikTok, post_id: 'v1'))
        ->toThrow(InvalidArgumentException::class, 'message is required.')
        ->and(fn (): CreateCommentData => new CreateCommentData(user: 'profile', platform: Platform::Instagram, post_id: '1', image_url: 'https://example.com/a.png'))
        ->toThrow(InvalidArgumentException::class, 'message is required.')
        ->and(fn (): CreateCommentData => new CreateCommentData(user: 'profile', message: 'Hi', platform: Platform::Facebook, post_id: '1', image_url: 'https://example.com/a.png'))
        ->toThrow(InvalidArgumentException::class, 'image_url and image are only supported for TikTok comments.')
        ->and(fn (): CreateCommentData => new CreateCommentData(user: 'profile', message: 'Hi', platform: Platform::Facebook, post_id: '1', target_linkedin_page_id: '  '))
        ->toThrow(InvalidArgumentException::class, 'target_linkedin_page_id is only supported for LinkedIn comments.')
        ->and(fn (): CreateCommentData => new CreateCommentData(user: 'profile', platform: Platform::TikTok, post_id: 'v1', image: 'https://example.com/a.png'))
        ->toThrow(InvalidArgumentException::class, 'image must be a local file input; use image_url for URLs.')
        ->and(fn (): CreateCommentData => new CreateCommentData(user: 'profile', message: 'Hi', platform: Platform::X, post_id: '1', target_linkedin_page_id: '123'))
        ->toThrow(InvalidArgumentException::class, 'target_linkedin_page_id is only supported for LinkedIn comments.');

    expect(fn (): CommentQueryData => new CommentQueryData(user: 'profile'))
        ->toThrow(InvalidArgumentException::class, 'Exactly one of comment_id, post_id, or post_url is required.')
        ->and(fn (): CreateCommentData => new CreateCommentData(
            user: 'profile',
            message: 'Thanks',
            platform: Platform::TikTok,
            comment_id: 'comment_123',
        ))->toThrow(InvalidArgumentException::class, 'post_id is required.')
        ->and(fn (): DeleteCommentData => new DeleteCommentData(
            user: 'profile',
            comment_id: 'comment_123',
            platform: Platform::LinkedIn,
        ))->toThrow(InvalidArgumentException::class, 'post_id is required.')
        ->and(fn (): CommentActionData => new CommentActionData(
            user: 'profile',
            action: CommentAction::Edit,
            platform: Platform::Facebook,
            comment_id: 'comment_123',
        ))->toThrow(InvalidArgumentException::class, 'message is required.')
        ->and(fn (): CommentActionData => new CommentActionData(
            user: 'profile',
            action: CommentAction::Hide,
            platform: Platform::YouTube,
            comment_id: 'comment_123',
            post_id: 'video_123',
            ban_author: false,
        ))->not->toThrow(InvalidArgumentException::class)
        ->and(fn (): CommentQueryData => new CommentQueryData(
            user: 'profile',
            platform: Platform::TikTok,
            post_url: 'https://tiktok.example/post',
            comment_id: 'parent_123',
        ))->toThrow(InvalidArgumentException::class, 'post_id is required when listing TikTok comment replies.')
        ->and(fn (): CreateCommentData => new CreateCommentData(
            user: 'profile',
            message: 'Thanks',
            platform: Platform::TikTok,
            post_id: 'post_123',
            post_url: 'https://tiktok.example/post',
        ))->toThrow(InvalidArgumentException::class, 'post_url cannot be used for TikTok comments; use post_id.')
        ->and(fn (): CreateCommentData => new CreateCommentData(
            user: 'profile',
            message: 'Thanks',
            platform: Platform::YouTube,
            post_id: 'post_123',
            attachment_url: 'https://example.com/image.jpg',
        ))->toThrow(InvalidArgumentException::class, 'attachment_url and attachment_share_url are only supported for Facebook comments.')
        ->and(fn (): CommentActionData => new CommentActionData(
            user: 'profile',
            action: CommentAction::Like,
            platform: Platform::Instagram,
            comment_id: 'comment_123',
        ))->toThrow(InvalidArgumentException::class, 'like is not supported for instagram comments.')
        ->and(fn (): CommentActionData => new CommentActionData(
            user: 'profile',
            action: CommentAction::Hide,
            platform: Platform::Facebook,
            comment_id: 'comment_123',
            ban_author: true,
        ))->toThrow(InvalidArgumentException::class, 'ban_author is only supported for YouTube hide actions.');
});

test('comment requests allow X likes and Threads reply deletes', function (): void {
    expect((new CommentActionData(user: 'profile', action: CommentAction::Like, platform: Platform::X, comment_id: '186'))->toArray())->toBe([
        'platform' => 'x',
        'user' => 'profile',
        'action' => 'like',
        'comment_id' => '186',
    ])->and((new DeleteCommentData(user: 'profile', comment_id: '179', platform: Platform::Threads))->toArray())->toBe([
        'platform' => 'threads',
        'user' => 'profile',
        'comment_id' => '179',
    ])->and(fn (): CommentActionData => new CommentActionData(user: 'profile', action: CommentAction::Hide, platform: Platform::X, comment_id: '186'))
        ->toThrow(InvalidArgumentException::class, 'hide is not supported for x comments.')
        ->and(fn (): CommentActionData => new CommentActionData(user: 'profile', action: CommentAction::Like, platform: Platform::LinkedIn, comment_id: '1'))
        ->toThrow(InvalidArgumentException::class, 'linkedin is not supported for moderating comments.');
});
test('request DTOs can be created from arrays', function (): void {
    expect(AnalyticsQueryData::fromArray([
        'platforms' => [Platform::Instagram, 'youtube'],
        'page_id' => '123',
    ])->toQuery())->toBe([
        'platforms' => 'instagram,youtube',
        'page_id' => '123',
    ])->and(fn (): AnalyticsQueryData => AnalyticsQueryData::fromArray(['page_id' => 123]))
        ->toThrow(InvalidArgumentException::class, 'page_id must be a string.');

    expect(GenerateJwtData::fromArray([
        'username' => 'profile',
        'platforms' => ['x'],
        'show_calendar' => 'true',
        'ui_labels' => ['connect.connectButton' => 'Connect'],
    ])->toArray())->toBe([
        'username' => 'profile',
        'platforms' => ['x'],
        'show_calendar' => true,
        'ui_labels' => ['connect.connectButton' => 'Connect'],
    ]);

    expect(NotificationConfigData::fromArray([
        'webhook' => 'true',
        'webhook_url' => 'https://example.com/webhook',
        'webhook_events' => [
            'upload_completed' => 'true',
            'social_account_connected' => 'false',
            'comment_received' => true,
        ],
    ])->toArray())->toBe([
        'channels' => ['webhook' => true],
        'webhook_url' => 'https://example.com/webhook',
        'webhook_events' => [
            'upload_completed' => true,
            'social_account_connected' => false,
            'comment_received' => true,
        ],
    ]);

    $jwtSettings = [
        'username' => 'profile',
        'ui_labels' => [],
        'connect_theme' => 'dark',
        'client_approval' => false,
        'preserve_settings' => true,
        'revoke_previous_links' => true,
    ];
    $jwtExpected = [
        'username' => 'profile',
        'connect_theme' => 'dark',
        'client_approval' => false,
        'preserve_settings' => true,
        'revoke_previous_links' => true,
        'ui_labels' => [],
    ];
    expect(GenerateJwtData::fromArray($jwtSettings)->toArray())->toBe($jwtExpected)
        ->and((new GenerateJwtData(
            username: 'profile',
            ui_labels: [],
            connect_theme: ConnectTheme::Dark,
            client_approval: false,
            preserve_settings: true,
            revoke_previous_links: true,
        ))->toArray())->toBe($jwtExpected)
        ->and(fn (): GenerateJwtData => GenerateJwtData::fromArray(['username' => 'profile', 'connect_theme' => 'sepia']))
        ->toThrow(InvalidArgumentException::class, 'connect_theme')
        ->and(fn (): GenerateJwtData => GenerateJwtData::fromArray(['username' => 'profile', 'revoke_previous_links' => []]))
        ->toThrow(InvalidArgumentException::class, 'revoke_previous_links');

    $telegramExpected = ['channels' => ['webhook' => false, 'telegram' => true], 'telegram_chat_id' => '123456789'];
    expect(NotificationConfigData::fromArray(['webhook' => false, 'telegram' => true, 'telegram_chat_id' => '123456789'])->toArray())
        ->toBe($telegramExpected)
        ->and((new NotificationConfigData(webhook: false, telegram: true, telegram_chat_id: '123456789'))->toArray())
        ->toBe($telegramExpected)
        ->and(fn (): NotificationConfigData => NotificationConfigData::fromArray(['telegram_chat_id' => 123456789]))
        ->toThrow(InvalidArgumentException::class, 'telegram_chat_id must be a string.');

    $video = UploadVideoData::fromArray([
        'video' => 'https://example.com/video.mp4',
        'user' => 'profile',
        'platform' => ['youtube'],
        'title' => 'Video',
        'async_upload' => 'true',
        'options' => ['youtube' => [
            'tags' => ['php'],
            'youtube_playlist_id' => 'playlist-123',
            'youtube_subtitles' => [
                ['language' => 'en', 'file' => __FILE__],
            ],
        ]],
        'idempotency_key' => 'idem-video',
    ]);
    $videoContents = array_column($video->toMultipart()->all(), 'contents', 'name');

    expect($video->idempotency_key)->toBe('idem-video')
        ->and($video->common->async_upload)->toBeTrue()
        ->and($videoContents['youtube_playlist_id'])->toBe('playlist-123')
        ->and($videoContents['tags[]'])->toBe('php')
        ->and($videoContents['youtube_subtitle_language_0'])->toBe('en');

    $text = UploadTextData::fromArray([
        'common' => ['user' => 'profile', 'platform' => ['x'], 'title' => 'Text'],
        'link_url' => 'https://example.com',
        'options' => ['x' => ['poll_options' => ['yes', 'no'], 'poll_duration' => '60']],
    ]);

    expect($text->common->title)->toBe('Text')
        ->and($text->options->x?->poll_options)->toBe(['yes', 'no'])
        ->and($text->options->x?->poll_duration)->toBe('60');

    expect(UploadPhotosData::fromArray([
        'photos' => ['https://example.com/photo.jpg'],
        'common' => new CommonUploadData(user: 'profile', platform: [Platform::Instagram]),
        'options' => new PlatformOptions(instagram: new InstagramOptions(media_type: InstagramMediaType::Image)),
    ])->options->instagram?->media_type)->toBe(InstagramMediaType::Image);

    expect(UploadDocumentData::fromArray([
        'document' => 'https://example.com/document.pdf',
        'user' => 'profile',
        'title' => 'Document',
        'platform' => ['linkedin'],
        'options' => ['linkedin' => ['visibility' => 'PUBLIC']],
    ])->options->linkedin?->visibility)->toBe(LinkedInVisibility::Public);
});

test('request DTOs can be converted to arrays', function (): void {
    $scheduledDate = new DateTimeImmutable('+30 days', new DateTimeZone('UTC'));

    $video = new UploadVideoData(
        video: 'https://example.com/video.mp4',
        common: new CommonUploadData(
            user: 'profile',
            platform: [Platform::YouTube],
            title: 'Video',
            scheduled_date: $scheduledDate,
            async_upload: false,
        ),
        options: new PlatformOptions(
            youtube: new YouTubeOptions(
                tags: ['php'],
                embeddable: false,
                youtube_playlist_id: 'playlist-123',
                youtube_subtitles: [
                    new YouTubeSubtitleData(language: 'en', file: __FILE__),
                ],
            ),
        ),
        idempotency_key: 'idem-video',
    );

    expect($video->toArray())->toBe([
        'video' => 'https://example.com/video.mp4',
        'common' => [
            'user' => 'profile',
            'platform' => ['youtube'],
            'title' => 'Video',
            'scheduled_date' => $scheduledDate->format(DateTimeInterface::ATOM),
            'async_upload' => false,
        ],
        'options' => ['youtube' => [
            'tags' => ['php'],
            'embeddable' => false,
            'youtube_playlist_id' => 'playlist-123',
            'youtube_subtitles' => [
                ['language' => 'en', 'file' => __FILE__],
            ],
        ],
        ],
        'idempotency_key' => 'idem-video',
    ]);

    expect(UploadTextData::fromArray([
        'common' => ['user' => 'profile', 'platform' => ['x'], 'title' => 'Text'],
        'options' => ['x' => ['x_long_text_as_post' => true]],
    ])->toArray())->toBe([
        'common' => ['user' => 'profile', 'platform' => ['x'], 'title' => 'Text'],
        'options' => ['x' => ['x_long_text_as_post' => true]],
    ]);

    expect(UploadDocumentData::fromArray([
        'document' => 'https://example.com/document.pdf',
        'user' => 'profile',
        'title' => 'Document',
        'platform' => ['linkedin'],
        'first_comment' => 'General first comment',
        'options' => ['linkedin' => ['linkedin_first_comment' => 'LinkedIn first comment']],
    ])->toArray())->toBe([
        'document' => 'https://example.com/document.pdf',
        'user' => 'profile',
        'title' => 'Document',
        'platform' => ['linkedin'],
        'first_comment' => 'General first comment',
        'options' => ['linkedin' => ['linkedin_first_comment' => 'LinkedIn first comment']],
    ]);

    expect(NotificationConfigData::webhook('https://example.com/webhook')->toArray())->toBe([
        'channels' => ['webhook' => true],
        'webhook_url' => 'https://example.com/webhook',
    ])->and(NotificationConfigData::webhook('https://example.com/webhook', [
        WebhookEvent::SocialAccountReauthRequired->value => false,
        WebhookEvent::UploadCompleted,
        WebhookEvent::DmReceived,
    ])->toArray())->toBe([
        'channels' => ['webhook' => true],
        'webhook_url' => 'https://example.com/webhook',
        'webhook_events' => [
            'social_account_reauth_required' => false,
            'upload_completed' => true,
            'dm_received' => true,
        ],
    ]);

    expect((new NotificationConfigData(
        webhook_events: ['future_event' => false, 'another_future_event'],
    ))->webhook_events)->toBe(['future_event' => false, 'another_future_event' => true])
        ->and(fn (): NotificationConfigData => new NotificationConfigData(
            webhook_events: [' '],
        ))->toThrow(InvalidArgumentException::class, 'webhook_events must contain event names or WebhookEvent values.')
        ->and(fn (): NotificationConfigData => new NotificationConfigData(
            webhook_events: [[]],
        ))->toThrow(InvalidArgumentException::class, 'webhook_events must contain event names')
        ->and(fn (): NotificationConfigData => new NotificationConfigData(
            webhook_events: ['upload_completed' => 'maybe'],
        ))->toThrow(InvalidArgumentException::class, 'webhook_events.upload_completed');
});

test('documented platform options round trip through arrays', function (): void {
    expect(PlatformOptions::fromArray([
        'instagram' => ['share_mode' => 'TRIAL_REELS_DONT_SHARE_TO_FOLLOWERS'],
        'x' => [
            'reply_to_id' => 'post-123',
            'exclude_reply_user_ids' => ['user-1', 'user-2'],
        ],
    ])->toArray())->toBe([
        'instagram' => ['share_mode' => 'TRIAL_REELS_DONT_SHARE_TO_FOLLOWERS'],
        'x' => [
            'reply_to_id' => 'post-123',
            'exclude_reply_user_ids' => ['user-1', 'user-2'],
        ],
    ])->and(PlatformOptions::fromArray([
        'tiktok' => ['tiktok_location_name' => 'Lagos'],
    ])->tiktok?->tiktok_location_name)->toBe('Lagos');
});

test('Facebook unpublished content type enum serializes to API values', function (): void {
    $upload = new UploadVideoData(
        video: 'https://example.com/video.mp4',
        common: new CommonUploadData(user: 'profile', platform: [Platform::Facebook], title: 'Video'),
        options: new PlatformOptions(facebook: new FacebookOptions(facebook_unpublished_content_type: FacebookUnpublishedContentType::Draft)),
    );

    expect((new PlatformOptions(facebook: new FacebookOptions(facebook_unpublished_content_type: FacebookUnpublishedContentType::InlineCreated)))->toArray())->toHaveKey('facebook.facebook_unpublished_content_type', 'INLINE_CREATED')
        ->and(PlatformOptions::fromArray([
            'facebook' => ['facebook_unpublished_content_type' => 'ADS_POST'],
        ])->toArray())->toHaveKey('facebook.facebook_unpublished_content_type', 'ADS_POST')
        ->and(array_column($upload->toMultipart()->all(), 'contents', 'name'))
        ->toHaveKey('facebook_unpublished_content_type', 'DRAFT');
});

test('Instagram share mode and YouTube license enums serialize to API values', function (): void {
    $upload = new UploadVideoData(
        video: 'https://example.com/video.mp4',
        common: new CommonUploadData(
            user: 'profile',
            platform: [Platform::Instagram, Platform::YouTube],
            title: 'Video',
        ),
        options: new PlatformOptions(
            instagram: new InstagramOptions(share_mode: InstagramShareMode::TrialReelsShareToFollowersIfLiked),
            youtube: new YouTubeOptions(license: YouTubeLicense::CreativeCommon),
        ),
    );

    expect((new PlatformOptions(
        instagram: new InstagramOptions(share_mode: InstagramShareMode::TrialReelsShareToFollowersIfLiked),
        youtube: new YouTubeOptions(license: YouTubeLicense::CreativeCommon),
    ))->toArray())->toMatchArray([
        'instagram' => ['share_mode' => 'TRIAL_REELS_SHARE_TO_FOLLOWERS_IF_LIKED'],
        'youtube' => ['license' => 'creativeCommon'],
    ])
        ->and(array_column($upload->toMultipart()->all(), 'contents', 'name'))
        ->toMatchArray([
            'share_mode' => 'TRIAL_REELS_SHARE_TO_FOLLOWERS_IF_LIKED',
            'license' => 'creativeCommon',
        ]);
});

test('request factories reject aliases and preserve typed history platforms', function (): void {
    foreach (['tiktok_is_ai_generated', 'is_ai_generated', 'tiktok_upload_to_draft', 'upload_to_draft'] as $alias) {
        expect(fn (): TikTokOptions => TikTokOptions::fromArray(['post_mode' => 'DIRECT_POST', $alias => true]))->toThrow(InvalidArgumentException::class, $alias);
    }
    expect(HistoryQueryData::fromArray(['platform' => Platform::X])->toQuery()['platform'])->toBe('x')
        ->and(fn (): HistoryQueryData => HistoryQueryData::fromArray(['profile' => 'john']))->toThrow(InvalidArgumentException::class, 'profile')
        ->and(fn (): UploadPhotosData => UploadPhotosData::fromArray(['photo' => 'bad', 'photos' => [__FILE__], 'platform' => ['x'], 'user' => 'john']))->toThrow(InvalidArgumentException::class, 'Unknown field photo')
        ->and(fn (): LinkedInOptions => LinkedInOptions::fromArray(['linkedin_poll_duration' => []]))->toThrow(InvalidArgumentException::class, 'linkedin_poll_duration');
});

test('TikTok sends the documented AI field for each media type', function (): void {
    $common = new CommonUploadData(user: 'profile', platform: [Platform::TikTok], title: 'Photo');

    $photo = new UploadPhotosData(
        photos: ['https://example.com/photo.jpg'],
        common: $common,
        options: new PlatformOptions(tiktok: new TikTokOptions(is_aigc: true)),
    );

    $video = new UploadVideoData(video: __FILE__, common: $common, options: $photo->options);
    expect(array_column($photo->toMultipart()->all(), 'contents', 'name'))
        ->toHaveKey('tiktok_is_ai_generated', 'true')->not->toHaveKey('is_aigc')
        ->and(array_column($video->toMultipart()->all(), 'contents', 'name'))
        ->toHaveKey('is_aigc', 'true')->not->toHaveKey('tiktok_is_ai_generated')
        ->and(TikTokOptions::fromArray(['post_mode' => 'MEDIA_UPLOAD'])->toArray())->toHaveKey('post_mode', 'MEDIA_UPLOAD');
});

test('current-platform helper responses expose documented fields', function (): void {
    $settings = TikTokPublishingSettingsResponse::fromArray([
        'success' => true,
        'privacy_level_options' => ['PUBLIC_TO_EVERYONE', 123],
        'max_video_post_duration_sec' => '600',
        'comment_disabled' => false,
        'duet_disabled' => 'true',
        'stitch_disabled' => false,
    ]);

    expect($settings->success)->toBeTrue()
        ->and($settings->privacy_level_options)->toBe([TikTokPrivacyLevel::PublicToEveryone])
        ->and($settings->max_video_post_duration_sec)->toBe(600)
        ->and($settings->duet_disabled)->toBeTrue();

    expect(InstagramPublishingLimitResponse::fromArray([
        'quota_usage' => '12',
        'quota_total' => 50,
        'remaining' => 38,
        'limit_reached' => false,
    ])->remaining)->toBe(38);

    expect(ThreadsPublishingLimitResponse::fromArray([
        'posts' => ['used' => 10],
        'replies' => ['remaining' => 997],
        'deletes' => ['used' => 2],
        'location_searches' => ['remaining' => 40],
    ])->posts)->toBeInstanceOf(ThreadsPublishingQuotaData::class)
        ->and(ThreadsPublishingLimitResponse::fromArray([
            'posts' => ['used' => 10],
            'replies' => ['remaining' => 997],
        ])->posts?->used)->toBe(10)
        ->and(ThreadsPublishingLimitResponse::fromArray(['deletes' => ['used' => 2]])->deletes?->used)->toBe(2)
        ->and(ThreadsPublishingLimitResponse::fromArray(['location_searches' => ['remaining' => 40]])->location_searches?->remaining)->toBe(40);

    $audience = AudienceResponse::fromArray([
        'platform' => 'tiktok',
        'range' => ['start_date' => '2026-08-01', 0 => 'invalid'],
        'audience' => ['countries' => [['country' => 'GB']], 1 => 'invalid'],
        'profile_actions' => ['email_clicks' => null, 'phone_number_clicks' => 0, 'extra' => false, 2 => 'invalid'],
        'activity_by_hour' => [['hour' => '9']],
        'benchmark_categories' => ['EDUCATION_AND_TRAINING', 123],
    ]);

    expect($audience->platform)->toBe('tiktok')
        ->and($audience->range?->start_date)->toBe('2026-08-01')
        ->and($audience->audience?->countries[0]->country)->toBe('GB')
        ->and($audience->profile_actions?->email_clicks)->toBeNull()
        ->and($audience->profile_actions?->phone_number_clicks)->toBe(0)
        ->and($audience->activity_by_hour[0]->hour)->toBe('9')
        ->and($audience->benchmark_categories)->toBe([BenchmarkCategory::EducationAndTraining]);

    $thumbnail = YouTubeThumbnailResponse::fromArray([
        'video_id' => 'video-1',
        'width' => '1280',
        'height' => 720,
        'thumbnails' => ['default' => ['url' => 'https://example.com/thumb.jpg']],
    ]);

    expect($thumbnail->video_id)->toBe('video-1')
        ->and($thumbnail->width)->toBe(1280)
        ->and($thumbnail->height)->toBe(720)
        ->and($thumbnail->thumbnails?->default)->toBeInstanceOf(YouTubeThumbnailData::class)
        ->and($thumbnail->thumbnails?->default?->url)->toBe('https://example.com/thumb.jpg');
});

test('explicit current platform options round trip without an additional fields bag', function (): void {
    $options = PlatformOptions::fromArray([
        'tiktok' => [
            'disable_inbox_fallback' => true,
            'tiktok_cover_image' => __FILE__,
            'tiktok_cover_image_url' => 'https://example.com/cover.jpg',
            'tiktok_is_ads_only' => true,
            'tiktok_location_id' => 'location-123',
            'tiktok_location_name' => 'Lagos',
            'tiktok_music_id' => 'music-123',
            'tiktok_music_start' => '100',
            'tiktok_music_end' => '200',
            'tiktok_music_volume' => '60',
            'tiktok_original_sound_volume' => '40',
            'tiktok_tto_invite_link' => 'https://example.com/invite',
        ],
        'instagram' => [
            'instagram_alt_text' => ['first', 'second'],
        ],
        'youtube' => [
            'youtube_notify_subscribers' => false,
            'youtube_publish_at' => '2026-12-01T12:00:00Z',
        ],
        'linkedin' => [
            'linkedin_disable_reshare' => true,
            'linkedin_alt_text' => ['first', 'second'],
            'linkedin_subtitles' => __FILE__,
            'linkedin_subtitles_url' => 'https://example.com/subtitles.srt',
            'linkedin_subtitles_text' => "1\n00:00:00,000 --> 00:00:01,000\nHello",
            'linkedin_link_title' => 'Title',
            'linkedin_link_description' => 'Description',
            'linkedin_thumbnail_alt_text' => 'Thumbnail',
            'linkedin_poll_question' => 'Question?',
            'linkedin_poll_options' => ['Yes', 'No'],
            'linkedin_poll_duration' => '1440',
        ],
        'facebook' => [
            'facebook_collaborators' => ['page-1', 'page-2'],
            'facebook_is_ai_generated' => true,
            'facebook_unpublished_content_type' => 'DRAFT',
            'facebook_no_story' => true,
            'facebook_secret' => true,
            'facebook_alt_text' => ['first', 'second'],
            'facebook_place_id' => 'place-123',
            'facebook_targeting' => ['countries' => ['NG']],
            'facebook_feed_targeting' => ['interests' => ['technology']],
            'facebook_call_to_action' => ['type' => 'SHOP_NOW'],
            'facebook_child_attachments' => [['link' => 'https://example.com/one']],
            'facebook_multi_share_end_card' => true,
        ],
        'x' => [
            'made_with_ai' => true,
            'x_alt_text' => ['first', 'second'],
            'x_subtitles_url' => 'https://example.com/subtitles.srt',
            'x_subtitles_language' => 'en',
            'x_subtitles_name' => 'English',
            'x_paid_partnership' => true,
            'x_article_title' => 'Article',
            'x_article_body' => 'Body',
            'x_article_content_state' => '{"blocks":[]}',
            'x_article_draft' => true,
            'x_article_cover_media' => 123,
        ],
        'threads' => [
            'threads_alt_text' => ['first', 'second'],
            'threads_reply_control' => 'followers_only',
            'threads_reply_to_id' => '123',
            'threads_quote_post_id' => '456',
            'threads_link_attachment' => 'https://example.com',
            'threads_poll_options' => ['Yes', 'No'],
            'threads_auto_publish_text' => true,
        ],
    ]);

    expect(array_merge(...array_values($options->toArray())))->toMatchArray([
        'tiktok_music_volume' => 60,
        'linkedin_poll_options' => ['Yes', 'No'],
        'linkedin_subtitles_url' => 'https://example.com/subtitles.srt',
        'linkedin_subtitles_text' => "1\n00:00:00,000 --> 00:00:01,000\nHello",
        'facebook_targeting' => ['countries' => ['NG']],
        'x_article_cover_media' => 123,
        'threads_poll_options' => ['Yes', 'No'],
    ])->not->toHaveKey('additional_fields');
});

test('documented common upload fields and platforms round trip through arrays', function (): void {
    $common = CommonUploadData::fromArray([
        'user' => 'profile',
        'platform' => [Platform::X, Platform::LinkedIn],
        'request_id' => 'request-123',
    ]);

    expect($common->toArray())->toBe([
        'user' => 'profile',
        'platform' => ['x', 'linkedin'],
        'request_id' => 'request-123',
    ]);
});

test('request DTO array factories cover defensive branches', function (): void {
    expect(AnalyticsQueryData::fromArray([
        'platforms' => 'youtube',
        'page_urn' => 'urn:li:page:123',
    ])->toArray())->toBe([
        'platforms' => ['youtube'],
        'page_urn' => 'urn:li:page:123',
    ])->and(AnalyticsQueryData::fromArray(['platforms' => ''])->toArray())->toBe([])
        ->and(fn (): AnalyticsQueryData => AnalyticsQueryData::fromArray(['platforms' => [123]]))
        ->toThrow(InvalidArgumentException::class, 'Unsupported platforms: int.');

    expect((new PlatformOptions)->toArray())->toBe([]);

    $scheduledDate = (new DateTimeImmutable('+30 days', new DateTimeZone('UTC')))->format(DateTimeInterface::ATOM);

    expect(CommonUploadData::fromArray([
        'user' => 'profile',
        'platform' => ['x'],
        'scheduled_date' => $scheduledDate,
        'max_posts_per_slot' => '2',
    ])->toArray())->toBe([
        'user' => 'profile',
        'platform' => ['x'],
        'scheduled_date' => $scheduledDate,
        'max_posts_per_slot' => 2,
    ]);

    expect(fn (): NotificationConfigData => NotificationConfigData::fromArray([
        'webhook_events' => 'upload_completed',
    ]))->toThrow(InvalidArgumentException::class, 'webhook_events must be an array.')
        ->and(fn (): NotificationConfigData => NotificationConfigData::fromArray([
            'channels' => 'webhook',
        ]))->toThrow(InvalidArgumentException::class, 'Unknown field channels in '.NotificationConfigData::class)
        ->and(fn (): CreateCommentData => CreateCommentData::fromArray([
            'user' => 'profile', 'message' => 'Hi', 'comment_id' => '1', 'atachment_url' => 'https://example.com/a.gif',
        ]))->toThrow(InvalidArgumentException::class, 'Unknown field atachment_url in '.CreateCommentData::class)
        ->and(fn (): AnalyticsQueryData => AnalyticsQueryData::fromArray(['day' => 7]))
        ->toThrow(InvalidArgumentException::class, 'Unknown field day')
        ->and(NotificationConfigData::fromArray([
            'webhook_events' => ['upload_completed'],
        ])->toArray())->toBe([
            'webhook_events' => ['upload_completed' => true],
        ])
        ->and(fn (): NotificationConfigData => NotificationConfigData::fromArray([
            'webhook_events' => [true],
        ]))->toThrow(InvalidArgumentException::class, 'webhook_events must contain event names');

    $photos = UploadPhotosData::fromArray([
        'photos' => ['https://example.com/photo.jpg'],
        'user' => 'profile',
        'platform' => 'instagram',
        'idempotency_key' => 'idem-photo',
    ]);

    expect($photos->toArray())->toBe([
        'photos' => ['https://example.com/photo.jpg'],
        'common' => ['user' => 'profile', 'platform' => ['instagram']],
        'idempotency_key' => 'idem-photo',
    ]);

    expect(fn (): UploadPhotosData => new UploadPhotosData(
        photos: [],
        common: new CommonUploadData(user: 'profile', platform: [Platform::Instagram]),
    ))->toThrow(InvalidArgumentException::class, 'At least one photo is required.');

    expect(fn (): UploadDocumentData => new UploadDocumentData(
        document: 'https://example.com/document.pdf',
        user: '',
        title: 'Document',
        platform: [Platform::LinkedIn],
    ))->toThrow(InvalidArgumentException::class, 'user is required.')
        ->and(fn (): UploadDocumentData => new UploadDocumentData(
            document: 'https://example.com/document.pdf',
            user: 'profile',
            title: '',
            platform: [Platform::LinkedIn],
        ))->toThrow(InvalidArgumentException::class, 'title is required.');

});

test('request DTOs cover date, label, and history error branches', function (): void {
    $scheduled = (new DateTimeImmutable('+1 day', new DateTimeZone('UTC')))->format(DateTimeInterface::ATOM);

    expect((new CommonUploadData(
        user: 'profile',
        platform: [Platform::X],
        scheduled_date: $scheduled,
        timezone: 'Africa/Lagos',
    ))->timezone)->toBe('Africa/Lagos')
        ->and(CommonUploadData::fromArray([
            'user' => 'profile',
            'platform' => ['x'],
            'scheduled_date' => null,
        ])->scheduled_date)->toBeNull();

    expect(fn (): GenerateJwtData => new GenerateJwtData(
        username: 'profile',
        ui_labels: [123 => 'Label'],
    ))->toThrow(InvalidArgumentException::class, 'ui_labels must map string keys to string values.')
        ->and(fn (): GenerateJwtData => new GenerateJwtData(
            username: 'profile',
            ui_labels: ['title' => 123],
        ))->toThrow(InvalidArgumentException::class, 'ui_labels must map string keys to string values.')
        ->and(fn (): GenerateJwtData => GenerateJwtData::fromArray([
            'username' => 'profile',
            'ui_labels' => 'invalid',
        ]))->toThrow(InvalidArgumentException::class, 'ui_labels must be an array.')
        ->and(fn (): GenerateJwtData => GenerateJwtData::fromArray([
            'username' => 'profile',
            'ui_labels' => ['title' => 123],
        ]))->toThrow(InvalidArgumentException::class, 'ui_labels must map string keys to string values.')
        ->and(fn (): GenerateJwtData => GenerateJwtData::fromArray([
            'username' => 'profile',
            'readonly_calendar' => 'typo',
        ]))->toThrow(InvalidArgumentException::class, 'readonly_calendar');

    // Upload-Post judges the dates themselves, so the SDK sends them unchanged.
    expect(array_intersect_key((new HistoryQueryData(start: '2026-02-01', end: '2026-01-01'))->toQuery(), ['start' => 0, 'end' => 0]))
        ->toBe(['start' => '2026-02-01', 'end' => '2026-01-01']);
});

test('generate jwt data maps platform enums and removes blank values', function (): void {
    $data = (new GenerateJwtData(
        username: 'profile',
        redirect_url: 'https://example.com/callback',
        logo_image: '',
        redirect_button_text: 'Return',
        platforms: [Platform::TikTok, Platform::X],
        show_calendar: true,
        readonly_calendar: false,
        connect_title: 'Connect accounts',
        connect_description: 'Choose platforms',
        language: JwtLanguage::English,
    ))->toArray();

    expect($data)->toBe([
        'username' => 'profile',
        'redirect_url' => 'https://example.com/callback',
        'redirect_button_text' => 'Return',
        'platforms' => ['tiktok', 'x'],
        'show_calendar' => true,
        'readonly_calendar' => false,
        'connect_title' => 'Connect accounts',
        'connect_description' => 'Choose platforms',
        'language' => 'en',
    ]);
});

test('generate jwt data validates required profile and language values', function (): void {
    expect(fn (): GenerateJwtData => new GenerateJwtData(username: ' '))
        ->toThrow(InvalidArgumentException::class, 'username is required.')
        ->and(fn (): GenerateJwtData => GenerateJwtData::fromArray(['username' => 'profile', 'language' => 123]))
        ->toThrow(InvalidArgumentException::class, 'language must be a string.')
        ->and(fn (): GenerateJwtData => GenerateJwtData::fromArray(['username' => 'profile', 'platforms' => ['pinterest']]))
        ->toThrow(InvalidArgumentException::class, 'Unsupported platforms: pinterest.');
});

test('generate jwt data sends documented and newer language codes', function (): void {
    expect((new GenerateJwtData(username: 'profile', language: JwtLanguage::Turkish))->toArray())->toHaveKey('language', 'tr')
        ->and(GenerateJwtData::fromArray(['username' => 'profile', 'language' => JwtLanguage::Japanese])->toArray())->toHaveKey('language', 'ja')
        ->and(GenerateJwtData::fromArray(['username' => 'profile', 'language' => 'nl'])->toArray())->toHaveKey('language', 'nl')
        ->and((new GenerateJwtData(username: 'profile', language: 'sw'))->toArray())->toHaveKey('language', 'sw')
        ->and((new GenerateJwtData(username: 'profile', language: ' '))->toArray())->not->toHaveKey('language');
});

test('response DTOs expose typed fields and raw payloads', function (): void {
    $generic = GenericResponse::fromArray(['nested' => ['value' => 'ok']]);
    $jwtFromApi = JwtResponse::fromArray(['success' => true, 'access_url' => 'https://connect.example.com/new', 'duration' => '36h', 'settings_preserved' => true]);
    $listFromData = ListResponse::fromArray(['data' => [['id' => 1]]]);
    $listFromItems = ListResponse::fromArray(['items' => [['id' => 2]]]);
    $listFromRawList = ListResponse::fromArray([['id' => 3]]);
    $status = StatusResponse::fromArray([
        'status' => 'completed',
        'request_id' => 123,
        'job_id' => 'job',
        'completed' => '1',
        'total' => 2,
        'message' => 'Published successfully',
        'results' => [[
            'platform' => 'tiktok',
            'upload_timestamp' => '2026-01-01T00:00:00Z',
            'skipped' => 'true',
            'skip_reason' => 'profile_platform_not_configured',
            'failure_stage' => 'profile_platform_validation',
            'thumbnail_error' => 'LinkedIn rejected the thumbnail.',
            'post_url' => 'Video sent to Inbox (No Public URL)',
            'restriction_reason' => 'daily_upload_limit',
            'restricted_until' => '2026-01-01T02:00:00Z',
            'retry_after_seconds' => '3600',
            'fallback_to_inbox' => 'true',
        ]],
        'last_update' => '2026-01-01T00:00:00Z',
    ]);
    $upload = UploadResponse::fromArray(['success' => true, 'request_id' => 123, 'job_id' => 456, 'message' => 'ok', 'results' => ['linkedin' => ['platform' => 'linkedin', 'post_id' => 1, 'article_id' => 2, 'draft' => false, 'photos_were_processed' => true, 'video_was_transcoded' => true, 'video_urn' => 'urn:li:video:1', 'document_urn' => 'urn:li:document:1', 'content_type' => 'application/pdf', 'file_size' => '42', 'filename' => 'deck.pdf', 'error_source' => 'linkedin', 'linkedin_status' => 502, 'retryable' => true, 'changes' => ['caption' => true], 'changes_per_image' => [['resized' => true]], 'prevalidation_metadata' => ['duration' => 10], 'first_comment_posted' => true, 'warnings' => ['notice']]], 'total_platforms' => '2', 'scheduled_date' => '2026-01-01T12:00:00Z', 'usage' => ['count' => '2', 'limit' => 100, 'last_reset' => '2026-01-01T00:00:00Z']]);
    $impressions = TotalImpressionsResponse::fromArray([
        'success' => true,
        'profile_username' => 'profile',
        'start_date' => '2026-01-01',
        'end_date' => '2026-01-07',
        'total_impressions' => '42',
        'metrics' => ['impressions' => 42],
        'per_platform' => ['instagram' => 42],
        'per_day' => ['2026-01-01' => 42],
        'platforms_filter' => ['instagram', 123],
    ]);
    $postAnalytics = PostAnalyticsResponse::fromArray([
        'success' => true,
        'post' => [
            'request_id' => 'request-123',
            'platform_post_id' => 'video-123',
            'platform' => 'youtube',
            'profile_username' => 'profile',
            'source' => 'api_uploaded',
            'post_title' => 'Post title',
            'post_caption' => 'Caption',
            'media_type' => 'video',
            'upload_timestamp' => '2026-02-10 14:30:00',
        ],
        'platforms' => [
            'youtube' => [
                'success' => true,
                'platform_post_id' => 'video-123',
                'post_url' => 'https://youtube.com/watch?v=video-123',
                'post_metrics' => ['views' => 42],
                'post_metrics_source' => 'platform_api',
                'profile_snapshot_at_post_date' => ['followers' => 10],
                'profile_snapshot_latest' => ['followers' => 12],
                'profile_snapshot_latest_date' => '2026-02-20',
                'available_metrics' => ['views', 123],
                'metric_labels' => ['views' => 'Video Views', 'invalid' => 123],
                'primary_impressions_field' => 'views',
            ],
        ],
    ]);
    $platformMetrics = PlatformMetricsResponse::fromArray([
        'youtube' => [
            'primary_impressions_field' => 'impressions',
            'available_metrics' => ['followers', 'views', 123],
            'metric_labels' => ['views' => 'Video Views', 'invalid' => 123],
        ],
    ]);
    $user = UserResponse::fromArray(['success' => true, 'profile' => ['username' => 'profile']]);
    $history = HistoryResponse::fromArray(['history' => [[
        'id' => 1,
        'external_id' => 'cms-post-123',
        'fallback_to_inbox' => 'true',
        'changes' => ['caption' => true],
        'prevalidation_metadata' => ['duration' => 10],
        'dashboard' => ['source' => 'dashboard'],
    ], ], 'in_progress' => [['id' => 2]], 'total' => '1', 'page' => '2', 'limit' => '50']);
    $scheduled = ScheduledPostsResponse::fromArray([
        'scheduled_posts' => [[
            'job_id' => 'job',
            'source_filename' => 'video.mp4',
            'caption' => 'Caption',
            'description' => 'Description',
            'platform_content' => ['tiktok' => ['title' => 'Title']],
            'fields' => ['privacy_level' => 'PUBLIC_TO_EVERYONE'],
            'has_cover' => 'true',
            'cover_preview_url' => 'https://example.com/cover.jpg',
            'has_preview' => true,
            'preview_url' => null,
            'thumbnail_url' => 'https://example.com/thumb.jpg',
            'original_timezone' => 'Africa/Lagos',
            'original_scheduled_str' => '2026-01-01 12:00:00',
        ]],
        'total' => '42',
        'limit' => '20',
        'offset' => '0',
    ]);
    $scheduledRootList = ScheduledPostsResponse::fromArray(['scheduled_posts' => [[
        'job_id' => 'job-from-root-list',
        'scheduled_date' => '2026-01-01T12:00:00Z',
        'post_type' => 'video',
        'profile_username' => 'profile',
        'title' => 'Scheduled post',
        'external_id' => 'cms-post-123',
    ]]]);
    $scheduledPost = ScheduledPostResponse::fromArray(['success' => true, 'job_id' => 'job', 'scheduled_date' => '2026-01-01T00:00:00Z', 'title' => 'Title', 'caption' => 'Caption']);
    $facebookPages = FacebookPagesResponse::fromArray(['success' => true, 'pages' => [['id' => 'facebook-page', 'followers' => '42', 'likes' => 40]]]);
    $facebookPagesPinRequired = FacebookPagesResponse::fromArray(['success' => true, 'pages' => [], 'page_pin_required' => true]);
    $linkedinPages = LinkedInPagesResponse::fromArray(['success' => true, 'pages' => [['id' => 'linkedin-page', 'vanityName' => 'company', 'followers' => 12]]]);
    $queueSettings = QueueSettingsResponse::fromArray([
        'success' => true,
        'queue_settings' => [
            'timezone' => 'America/New_York',
            'slots' => [['hour' => 9, 'minute' => 0]],
            'days_of_week' => [0, 1, 2, 3, 4, 5, 6],
            'max_posts_per_slot' => 1,
            'full_slots' => [],
            'slots_mode' => 'auto',
            'effective_slots' => [['hour' => 18, 'minute' => 30]],
            'auto_slots' => [['hour' => 18, 'minute' => 30]],
            'auto_slots_info' => [
                'computed_at' => '2026-01-01T00:00:00Z',
                'timezone' => 'America/New_York',
                'count' => '1',
                'status' => 'ok',
                'platforms' => ['instagram' => ['source' => 'account', 'confidence' => 'high'], 0 => ['source' => 'ignored'], 'tiktok' => 'invalid'],
            ],
            'auto_platforms' => ['instagram'],
        ],
    ]);
    $queueSettingsWithoutArray = QueueSettingsResponse::fromArray([
        'success' => true,
        'queue_settings' => 'invalid',
    ]);
    $queueSettingsWithNumericKeys = QueueSettingsResponse::fromArray([
        'success' => true,
        'queue_settings' => [
            ['hour' => 9, 'minute' => 0],
            'timezone' => 'America/New_York',
        ],
    ]);
    $queuePreview = QueuePreviewResponse::fromArray([
        'success' => true,
        'timezone' => 'America/New_York',
        'max_posts_per_slot' => '3',
        'slots_mode' => 'fixed',
        'slots' => [[
            'datetime_utc' => '2026-01-01T14:00:00+00:00',
            'scheduled_posts' => [
                ['job_id' => 'legacy-job', 'title' => 'Legacy scheduled post', 'platforms' => ['instagram']],
                ['job_id' => 'second-job', 'title' => 'Second post', 'platforms' => ['tiktok', 'x']],
            ],
            'scheduled_post' => [
                'job_id' => 'legacy-job',
                'title' => 'Legacy scheduled post',
                'platforms' => ['instagram'],
            ],
        ]],
        'next_available' => '2026-01-01T14:00:00+00:00',
    ]);
    $queueSlotFull = QueueSlotFullResponse::fromArray([
        'success' => true,
        'message' => 'Slot marked as full',
        'full_slots' => ['2026-01-01T14:00:00+00:00'],
    ]);
    $queueNextSlot = QueueNextSlotResponse::fromArray([
        'success' => true,
        'next_slot' => [
            'datetime_utc' => '2026-01-01T14:00:00+00:00',
            'datetime_local' => '2026-01-01T09:00:00-05:00',
            'timezone' => 'America/New_York',
        ],
    ]);
    $queueNextSlotEmpty = QueueNextSlotResponse::fromArray([
        'success' => true,
        'next_slot' => null,
        'message' => 'No available slots found',
    ]);
    $users = UserProfilesResponse::fromArray(['success' => true, 'profiles' => [[
        'username' => 'profile',
        'display_name' => 'Acme Corp',
        'created_at' => '2025-04-02T17:44:33.229755',
    ]], 'limit' => '5', 'plan' => 'basic']);
    $notifications = NotificationConfigResponse::fromArray([
        'success' => true,
        'notifications' => [
            'channels' => ['webhook' => true, 'telegram' => false],
            'webhook_url' => 'https://example.com/webhook',
            'webhook_secret' => 'whsec_1',
            'webhook_events' => ['upload_completed' => true, 'social_account_connected' => 'yes', 0 => true],
        ],
    ]);
    $preferences = UserPreferencesResponse::fromArray([
        'success' => true,
        'preferences' => ['weekStartDay' => 1],
    ]);

    expect($generic->get('nested.value'))->toBe('ok')
        ->and($generic->toArray())->toBe(['nested' => ['value' => 'ok']])
        ->and($jwtFromApi->success)->toBeTrue()
        ->and($jwtFromApi->access_url)->toBe('https://connect.example.com/new')
        ->and($jwtFromApi->settings_preserved)->toBeTrue()
        ->and($jwtFromApi->duration)->toBe('36h')
        ->and($listFromData->items[0]->id)->toBe('1')
        ->and($listFromItems->items[0]->id)->toBe('2')
        ->and($listFromRawList->items[0]->id)->toBe('3')
        ->and(ListResponse::fromArray(['data' => 'invalid'])->items)->toBe([])
        ->and(CommentsResponse::fromArray(['comments' => 'invalid'])->comments)->toBe([])
        ->and($status->status)->toBe(UploadStatus::Completed)
        ->and($status->request_id)->toBe('123')
        ->and($status->job_id)->toBe('job')
        ->and($status->completed)->toBe(1)
        ->and($status->total)->toBe(2)
        ->and($status->message)->toBe('Published successfully')
        ->and($status->results[0]->platform)->toBe('tiktok')
        ->and($status->results[0]->upload_timestamp)->toBe('2026-01-01T00:00:00Z')
        ->and($status->results[0]->skipped)->toBeTrue()
        ->and($status->results[0]->skip_reason)->toBe('profile_platform_not_configured')
        ->and($status->results[0]->failure_stage)->toBe('profile_platform_validation')
        ->and($status->results[0]->thumbnail_error)->toBe('LinkedIn rejected the thumbnail.')
        ->and($status->results[0]->url)->toBeNull()
        ->and($status->results[0]->post_url)->toBe('Video sent to Inbox (No Public URL)')
        ->and($status->results[0]->restriction_reason)->toBe('daily_upload_limit')
        ->and($status->results[0]->restricted_until)->toBe('2026-01-01T02:00:00Z')
        ->and($status->results[0]->retry_after_seconds)->toBe(3600)
        ->and($status->results[0]->fallback_to_inbox)->toBeTrue()
        ->and($postAnalytics->success)->toBeTrue()
        ->and($postAnalytics->post?->request_id)->toBe('request-123')
        ->and($postAnalytics->post?->source)->toBe(PostSource::ApiUploaded)
        ->and($postAnalytics->platforms->youtube->post_url)->toBe('https://youtube.com/watch?v=video-123')
        ->and($postAnalytics->platforms->youtube->post_metrics?->views)->toBe(42)
        ->and($postAnalytics->platforms->youtube->available_metrics)->toBe(['views'])
        ->and($postAnalytics->platforms->youtube->metric_labels)->toBe(['views' => 'Video Views'])
        ->and($postAnalytics->platforms->youtube->primary_impressions_field)->toBe('views')
        ->and($platformMetrics->youtube->primary_impressions_field)->toBe('impressions')
        ->and($platformMetrics->youtube->available_metrics)->toBe(['followers', 'views'])
        ->and($platformMetrics->youtube->metric_labels)->toBe(['views' => 'Video Views'])
        ->and($status->last_update)->toBe('2026-01-01T00:00:00Z')
        ->and($upload->request_id)->toBe('123')
        ->and($upload->job_id)->toBe('456')
        ->and($upload->message)->toBe('ok')
        ->and($upload->success)->toBeTrue()
        ->and($upload->total_platforms)->toBe(2)
        ->and($upload->scheduled_date)->toBe('2026-01-01T12:00:00Z')
        ->and($upload->usage?->count)->toBe(2)
        ->and($upload->usage?->limit)->toBe(100)
        ->and($upload->results->linkedin->platform)->toBe('linkedin')
        ->and($upload->results->linkedin->post_id)->toBe('1')
        ->and($upload->results->linkedin->article_id)->toBe('2')
        ->and($upload->results->linkedin->draft)->toBeFalse()
        ->and($upload->results->linkedin->photos_were_processed)->toBeTrue()
        ->and($upload->results->linkedin->video_was_transcoded)->toBeTrue()
        ->and($upload->results->linkedin->video_urn)->toBe('urn:li:video:1')
        ->and($upload->results->linkedin->document_urn)->toBe('urn:li:document:1')
        ->and($upload->results->linkedin->content_type)->toBe('application/pdf')
        ->and($upload->results->linkedin->file_size)->toBe(42)
        ->and($upload->results->linkedin->filename)->toBe('deck.pdf')
        ->and($upload->results->linkedin->error_source)->toBe('linkedin')
        ->and($upload->results->linkedin->linkedin_status)->toBe(502)
        ->and($upload->results->linkedin->retryable)->toBeTrue()
        ->and($upload->results->linkedin->changes)->toBe(['caption' => true])
        ->and($upload->results->linkedin->changes_per_image)->toBe([['resized' => true]])
        ->and($upload->results->linkedin->prevalidation_metadata)->toBe(['duration' => 10])
        ->and($upload->results->linkedin->first_comment_posted)->toBeTrue()
        ->and($upload->results->linkedin->warnings)->toBe(['notice'])
        ->and($impressions->total_impressions)->toBe(42)
        ->and($impressions->metrics?->impressions)->toBe(42)
        ->and($impressions->platforms_filter)->toBe(['instagram'])
        ->and($user->success)->toBeTrue()
        ->and($user->profile?->username)->toBe('profile')
        ->and($history->history[0]->external_id)->toBe('cms-post-123')
        ->and($history->history[0]->fallback_to_inbox)->toBeTrue()
        ->and($history->history[0]->changes)->toBe(['caption' => true])
        ->and($history->history[0]->prevalidation_metadata)->toBe(['duration' => 10])
        ->and($history->history[0]->dashboard)->toBe(['source' => 'dashboard'])
        ->and($history->history[0]->raw)->toBe([
            'id' => 1,
            'external_id' => 'cms-post-123',
            'fallback_to_inbox' => 'true',
            'changes' => ['caption' => true],
            'prevalidation_metadata' => ['duration' => 10],
            'dashboard' => ['source' => 'dashboard'],
        ])
        ->and($history->total)->toBe(1)
        ->and($history->in_progress[0]->raw)->toBe(['id' => 2])
        ->and($scheduled->scheduled_posts[0]->job_id)->toBe('job')
        ->and($scheduled->total)->toBe(42)
        ->and($scheduled->limit)->toBe(20)
        ->and($scheduled->offset)->toBe(0)
        ->and($scheduled->scheduled_posts[0]->source_filename)->toBe('video.mp4')
        ->and($scheduled->scheduled_posts[0]->caption)->toBe('Caption')
        ->and($scheduled->scheduled_posts[0]->description)->toBe('Description')
        ->and($scheduled->scheduled_posts[0]->platform_content['tiktok']->title)->toBe('Title')
        ->and($scheduled->scheduled_posts[0]->fields)->toBe(['privacy_level' => 'PUBLIC_TO_EVERYONE'])
        ->and($scheduled->scheduled_posts[0]->has_cover)->toBeTrue()
        ->and($scheduled->scheduled_posts[0]->cover_preview_url)->toBe('https://example.com/cover.jpg')
        ->and($scheduled->scheduled_posts[0]->has_preview)->toBeTrue()
        ->and($scheduled->scheduled_posts[0]->thumbnail_url)->toBe('https://example.com/thumb.jpg')
        ->and($scheduled->scheduled_posts[0]->original_timezone)->toBe('Africa/Lagos')
        ->and($scheduled->scheduled_posts[0]->original_scheduled_str)->toBe('2026-01-01 12:00:00')
        ->and($scheduledRootList->scheduled_posts[0]->job_id)->toBe('job-from-root-list')
        ->and($scheduledRootList->scheduled_posts[0]->profile_username)->toBe('profile')
        ->and($scheduledRootList->scheduled_posts[0]->external_id)->toBe('cms-post-123')
        ->and($scheduledRootList->scheduled_posts[0]->post_type)->toBe(ScheduledPostType::Video)
        ->and($scheduledPost->job_id)->toBe('job')
        ->and($scheduledPost->caption)->toBe('Caption')
        ->and($facebookPages->pages[0]->id)->toBe('facebook-page')
        ->and($facebookPages->pages[0]->followers)->toBe(42)
        ->and($facebookPages->pages[0]->likes)->toBe(40)
        ->and($facebookPagesPinRequired->pages)->toBe([])
        ->and($facebookPagesPinRequired->page_pin_required)->toBeTrue()
        ->and($linkedinPages->pages[0]->vanityName)->toBe('company')
        ->and($linkedinPages->page_pin_required)->toBeNull()
        ->and($linkedinPages->pages[0]->followers)->toBe(12)
        ->and($queueSettings->queue_settings?->timezone)->toBe('America/New_York')
        ->and($queueSettings->queue_settings?->slots[0]->hour)->toBe(9)
        ->and($queueSettings->queue_settings?->slots_mode)->toBe(QueueSlotsMode::Auto)
        ->and($queueSettings->queue_settings?->effective_slots[0]->hour)->toBe(18)
        ->and($queueSettings->queue_settings?->auto_slots[0]->minute)->toBe(30)
        ->and($queueSettings->queue_settings?->auto_slots_info?->count)->toBe(1)
        ->and($queueSettings->queue_settings?->auto_slots_info?->computed_at)->toBe('2026-01-01T00:00:00Z')
        ->and(array_keys($queueSettings->queue_settings->auto_slots_info->platforms ?? []))->toBe(['instagram'])
        ->and($queueSettings->queue_settings?->auto_slots_info?->platforms['instagram']->confidence)->toBe('high')
        ->and($queueSettings->queue_settings?->auto_platforms)->toBe(['instagram'])
        ->and($queueSettingsWithoutArray->queue_settings)->toBeNull()
        ->and($queueSettingsWithNumericKeys->queue_settings?->timezone)->toBe('America/New_York')
        ->and($queuePreview->timezone)->toBe('America/New_York')
        ->and($queuePreview->max_posts_per_slot)->toBe(3)
        ->and($queuePreview->slots_mode)->toBe(QueueSlotsMode::Fixed)
        ->and($queuePreview->slots[0]->scheduled_posts[1]->job_id)->toBe('second-job')
        ->and($queuePreview->slots[0]->scheduled_posts[1]->platforms)->toBe(['tiktok', 'x'])
        ->and($queuePreview->slots[0]->datetime_utc)->toBe('2026-01-01T14:00:00+00:00')
        ->and($queuePreview->slots[0]->scheduled_post?->job_id)->toBe('legacy-job')
        ->and($queuePreview->slots[0]->scheduled_post?->platforms)->toBe(['instagram'])
        ->and($queuePreview->next_available)->toBe('2026-01-01T14:00:00+00:00')
        ->and($queueSlotFull->message)->toBe('Slot marked as full')
        ->and($queueSlotFull->full_slots)->toBe(['2026-01-01T14:00:00+00:00'])
        ->and($queueNextSlot->next_slot?->timezone)->toBe('America/New_York')
        ->and($queueNextSlot->next_slot?->datetime_local)->toBe('2026-01-01T09:00:00-05:00')
        ->and($queueNextSlotEmpty->next_slot)->toBeNull()
        ->and($queueNextSlotEmpty->message)->toBe('No available slots found')
        ->and($users->profiles[0]->username)->toBe('profile')
        ->and($users->profiles[0]->display_name)->toBe('Acme Corp')
        ->and($users->profiles[0]->created_at)->toBe('2025-04-02T17:44:33.229755')
        ->and($users->limit)->toBe(5)
        ->and($users->plan)->toBe(UserPlan::Basic)
        ->and(UserProfilesResponse::fromArray(['plan' => 'pro'])->plan)->toBeNull()
        ->and($notifications->success)->toBeTrue()
        ->and($notifications->notifications?->webhook_url)->toBe('https://example.com/webhook')
        ->and($notifications->notifications?->webhook_secret)->toBe('whsec_1')
        ->and($notifications->notifications?->channels?->webhook)->toBeTrue()
        ->and($notifications->notifications?->channels?->telegram)->toBeFalse()
        ->and($notifications->notifications?->webhook_events)->toBe(['upload_completed' => true])
        ->and(NotificationConfigResponse::fromArray(['notifications' => []])->notifications?->channels)->toBeNull()
        ->and($preferences->success)->toBeTrue()
        ->and($preferences->preferences?->weekStartDay)->toBe(WeekStartDay::Monday)
        ->and(UserPreferencesResponse::fromArray(['preferences' => ['weekStartDay' => 5]])->preferences?->weekStartDay)->toBeNull()
        ->and(UserPreferencesResponse::fromArray(['preferences' => []])->preferences?->weekStartDay)->toBeNull();
});

test('response collections expose endpoint-specific DTO fields and preserve unknown fields', function (): void {
    $comments = CommentsResponse::fromArray(['partial' => true, 'source' => 'mentions', 'comments' => [[
        'id' => 'comment-1',
        'text' => 'Great post!',
        'timestamp' => '2026-01-01T12:00:00+00:00',
        'user' => ['id' => 'user-1', 'username' => 'commenter'],
        'provider_metadata' => ['future_field' => true],
    ], [
        'id' => 'reply-1',
        'username' => 'threads_user',
        'parent_id' => 'comment-1',
        'hidden' => false,
        'is_owner' => true,
        'like_count' => '0',
        'comment_urn' => 'urn:li:comment:(urn:li:activity:1,2)',
        'from' => ['id' => 'page-1'],
    ]], 'pagination' => ['next_cursor' => 'cursor-1', 'has_next' => true], 'warning' => 'Reconnect Threads to read every reply.', 'from_snapshot' => true, 'as_of' => '2026-11-30T18:42:10Z', 'notice' => 'Stored X data', 'live_limit_reason' => 'unpaid']);
    $media = MediaResponse::fromArray(['media' => [[
        'id' => 'media-1',
        'caption' => 'A caption',
        'media_type' => 'IMAGE',
        'media_url' => 'https://example.com/image.jpg',
        'permalink' => 'https://example.com/post',
        'timestamp' => '2026-01-01T12:00:00+00:00',
        'thumbnail_url' => 'https://example.com/thumb.jpg',
    ], [
        'id' => 'carousel-1',
        'media_type' => 'CAROUSEL_ALBUM',
        'media_url' => null,
        'children' => [
            ['id' => 'child-1', 'media_type' => 'VIDEO', 'media_url' => 'https://example.com/item.mp4', 'thumbnail_url' => 'https://example.com/item.jpg', 'timestamp' => '2025-06-13T09:00:00+0000'],
            'invalid',
        ],
    ], [
        'id' => 'unknown-type',
        'media_type' => 'REEL',
        'threads' => ['media_type' => 'TEXT_POST', 'is_quote_post' => false, 'topic_tag' => 'php', 'quoted_post' => ['id' => '9'], 'poll_attachment' => ['total_votes' => 3]],
    ]], 'pagination' => ['next_cursor' => 'cursor-2', 'has_more' => true, 'limit' => 50], 'from_snapshot' => false, 'live_limit_reason' => 'other']);
    $history = HistoryResponse::fromArray(['history' => [[
        'profile_username' => 'profile',
        'platform' => 'instagram',
        'media_type' => 'photo',
        'upload_timestamp' => '2026-01-01T12:00:00+00:00',
        'success' => true,
        'platform_post_id' => 'post-1',
        'post_url' => 'https://example.com/post',
        'request_id' => 'req-1',
        'dashboard' => true,
    ]]]);
    $profiles = UserProfilesResponse::fromArray(['profiles' => [[
        'username' => 'profile',
        'social_accounts' => [
            'instagram' => ['display_name' => 'Instagram profile'],
            'invalid-numeric-key',
        ],
    ], [
        'username' => 'profile-with-invalid-accounts',
        'social_accounts' => 'invalid',
    ]]]);

    expect($comments->comments[0]->user?->username)->toBe('commenter')
        ->and($comments->comments[0]->user?->id)->toBe('user-1')
        ->and($comments->comments[0]->username)->toBeNull()
        ->and($comments->comments[0]->raw['provider_metadata'])->toBe(['future_field' => true])
        ->and($comments->pagination?->has_next)->toBeTrue()
        ->and($comments->pagination?->next_cursor)->toBe('cursor-1')
        ->and($comments->partial)->toBeTrue()
        ->and($comments->source)->toBe('mentions')
        ->and($comments->warning)->toBe('Reconnect Threads to read every reply.')
        ->and([$comments->from_snapshot, $comments->as_of, $comments->notice])->toBe([true, '2026-11-30T18:42:10Z', 'Stored X data'])
        ->and($comments->live_limit_reason)->toBe(LiveLimitReason::Unpaid)
        ->and($comments->comments[1]->user)->toBeNull()
        ->and($comments->comments[1]->username)->toBe('threads_user')
        ->and([$comments->comments[1]->parent_id, $comments->comments[1]->hidden, $comments->comments[1]->is_owner, $comments->comments[1]->like_count])->toBe(['comment-1', false, true, 0])
        ->and($comments->comments[1]->comment_urn)->toBe('urn:li:comment:(urn:li:activity:1,2)')
        ->and($comments->comments[1]->from)->toBe(['id' => 'page-1'])
        ->and($comments->comments[1]->parent)->toBe([])
        ->and($media->media[0]->media_type)->toBe(MediaType::Image)
        ->and($media->media[0]->permalink)->toBe('https://example.com/post')
        ->and($media->pagination?->limit)->toBe(50)
        ->and($media->pagination?->has_more)->toBeTrue()
        ->and($media->pagination?->next_cursor)->toBe('cursor-2')
        ->and($media->from_snapshot)->toBeFalse()
        ->and($media->live_limit_reason)->toBeNull()
        ->and($media->media[0]->children)->toBe([])
        ->and($media->media[1]->media_type)->toBe(MediaType::CarouselAlbum)
        ->and($media->media[1]->media_url)->toBeNull()
        ->and($media->media[1]->children)->toHaveCount(1)
        ->and($media->media[1]->children[0]->media_type)->toBe(MediaType::Video)
        ->and($media->media[1]->threads)->toBeNull()
        ->and([$media->media[2]->threads?->media_type, $media->media[2]->threads?->is_quote_post, $media->media[2]->threads?->topic_tag, $media->media[2]->threads?->quoted_post, $media->media[2]->threads?->poll_attachment])->toBe([ThreadsMediaType::TextPost, false, 'php', ['id' => '9'], ['total_votes' => 3]])
        ->and([$media->media[1]->children[0]->id, $media->media[1]->children[0]->media_url, $media->media[1]->children[0]->thumbnail_url, $media->media[1]->children[0]->timestamp])->toBe(['child-1', 'https://example.com/item.mp4', 'https://example.com/item.jpg', '2025-06-13T09:00:00+0000'])
        ->and($media->media[2]->media_type)->toBeNull()
        ->and($history->history[0]->platform_post_id)->toBe('post-1')
        ->and($history->history[0]->request_id)->toBe('req-1')
        ->and($history->history[0]->dashboard)->toBeTrue()
        ->and(array_keys(iterator_to_array($profiles->profiles[0]->social_accounts)))->toBe(['instagram'])
        ->and($profiles->profiles[0]->social_accounts->instagram?->display_name)->toBe('Instagram profile')
        ->and(iterator_to_array($profiles->profiles[1]->social_accounts))->toBe([]);
});

test('response DTOs convert empty values to null', function (): void {
    expect(JwtResponse::fromArray(['access_url' => '', 'duration' => ''])->access_url)->toBeNull()
        ->and(StatusResponse::fromArray(['status' => '', 'request_id' => '', 'job_id' => ''])->status)->toBeNull()
        ->and(UploadResponse::fromArray(['request_id' => '', 'job_id' => '', 'status' => '', 'message' => ''])->request_id)->toBeNull()
        ->and(UserResponse::fromArray(['profile' => ['username' => '', 'display_name' => '']])->profile?->display_name)->toBeNull();
});

test('page and message responses expose documented fields', function (): void {
    $facebookSelection = FacebookPageSelectionResponse::fromArray([
        'success' => 'true',
        'pages' => [['id' => 'fb-1', 'name' => 'Page One'], 'invalid'],
        'selected_page_id' => 104,
        'selected_page_name' => 'Page One',
    ]);
    $linkedinSelection = LinkedInPageSelectionResponse::fromArray([
        'success' => true,
        'pages' => [['id' => 'li-1', 'vanityName' => 'acme']],
        'selected_page_id' => null,
        'selected_page_name' => null,
    ]);
    $facebookPin = FacebookPagePinResponse::fromArray(['success' => true, 'facebook_page_id' => 104, 'facebook_page_name' => 'Page One']);
    $linkedinPin = LinkedInPagePinResponse::fromArray(['success' => true, 'linkedin_page_id' => '1049', 'linkedin_page_name' => 'Acme']);
    $message = MessageResponse::fromArray(['success' => true, 'message' => 'User deleted']);

    expect($facebookSelection->success)->toBeTrue()
        ->and($facebookSelection->pages)->toHaveCount(1)
        ->and($facebookSelection->pages[0]->name)->toBe('Page One')
        ->and($facebookSelection->selected_page_id)->toBe('104')
        ->and($facebookSelection->selected_page_name)->toBe('Page One')
        ->and($linkedinSelection->pages[0]->vanityName)->toBe('acme')
        ->and($linkedinSelection->selected_page_id)->toBeNull()
        ->and($facebookPin->facebook_page_id)->toBe('104')
        ->and($facebookPin->facebook_page_name)->toBe('Page One')
        ->and($linkedinPin->linkedin_page_id)->toBe('1049')
        ->and($linkedinPin->linkedin_page_name)->toBe('Acme')
        ->and($message->success)->toBeTrue()
        ->and($message->message)->toBe('User deleted')
        ->and($message->raw)->toBe(['success' => true, 'message' => 'User deleted'])
        ->and(CommentsResponse::fromArray(['comments' => []])->get('missing'))->toBeNull()
        ->and(HistoryResponse::fromArray(['history' => []])->get('missing'))->toBeNull()
        ->and(MediaResponse::fromArray(['media' => []])->get('missing'))->toBeNull()
        ->and(QueuePreviewResponse::fromArray(['slots' => []])->get('missing'))->toBeNull()
        ->and(ScheduledPostsResponse::fromArray(['scheduled_posts' => []])->get('missing'))->toBeNull()
        ->and(UserProfilesResponse::fromArray(['profiles' => []])->get('missing'))->toBeNull();
});

test('TikTok music and location responses expose typed data and raw payloads', function (): void {
    $music = TikTokMusicSearchResponse::fromArray([
        'success' => true,
        'query' => 'neon',
        'genre' => 'POP',
        'country_code' => 'US',
        'date_range' => '7DAY',
        'limit' => '5',
        'total' => '1',
        'tracks' => [[
            'id' => 701,
            'commercial_music_id' => 698,
            'title' => 'Neon Skyline',
            'artist' => 'Wave Theory',
            'duration' => '178',
            'rank' => 1,
            'genres' => ['POP', 123, null],
            'cover_url' => 'https://example.com/cover.jpg',
            'preview_url' => 'https://example.com/preview.mp3',
        ]],
        'catalog' => [
            'tracks_indexed' => '442',
            'genres_indexed' => ['ALL', 123],
            'cached' => 'true',
        ],
    ]);
    $trending = TikTokTrendingMusicResponse::fromArray([
        'success' => true,
        'genre' => 'HIP_HOP/RAP',
        'country_code' => 'ES',
        'date_range' => '30DAY',
        'tracks' => [['id' => 'track-1', 'title' => 'Calle']],
    ]);

    expect($music->query)->toBe('neon')
        ->and($music->date_range)->toBe(TikTokMusicDateRange::SevenDays)
        ->and($music->limit)->toBe(5)
        ->and($music->total)->toBe(1)
        ->and($music->tracks[0])->toBeInstanceOf(TikTokMusicTrackData::class)
        ->and($music->tracks[0]->id)->toBe('701')
        ->and($music->tracks[0]->genres)->toBe(['POP'])
        ->and($music->catalog?->tracks_indexed)->toBe(442)
        ->and($music->catalog?->genres_indexed)->toBe(['ALL'])
        ->and($music->catalog?->cached)->toBeTrue()
        ->and($music->raw['query'])->toBe('neon')
        ->and($trending->genre)->toBe('HIP_HOP/RAP')
        ->and($trending->country_code)->toBe('ES')
        ->and($trending->date_range)->toBe(TikTokMusicDateRange::ThirtyDays)
        ->and($trending->tracks[0]->title)->toBe('Calle')
        ->and(TikTokTrendingMusicResponse::fromArray(['date_range' => 'YEAR'])->date_range)->toBeNull()
        ->and(TikTokMusicSearchResponse::fromArray(['catalog' => 'invalid'])->catalog)->toBeNull();

    $locations = TikTokLocationsResponse::fromArray([
        'success' => true,
        'query' => 'museum',
        'locations' => [[
            'location_id' => 'place-1',
            'location_name' => 'Museum',
            'location_address' => 'Main Street',
        ]],
    ]);

    expect($locations->locations[0])->toBeInstanceOf(TikTokLocationData::class)
        ->and($locations->locations[0]->location_id)->toBe('place-1')
        ->and($locations->locations[0]->location_name)->toBe('Museum')
        ->and(TikTokLocationsResponse::fromArray(['locations' => 'invalid'])->locations)->toBe([])
        ->and(TikTokMusicTrackData::fromArray(['genres' => 'invalid'])->genres)->toBe([]);
});

test('youtube subtitle data adds media subtitle fields', function (): void {
    $payload = new MultipartPayload;

    (new YouTubeSubtitleData(language: 'en', file: __FILE__))->addTo($payload, 1);

    $parts = $payload->all();

    expect($parts[0])->toBe(['name' => 'youtube_subtitle_language_1', 'contents' => 'en'])
        ->and($parts[1]['name'])->toBe('youtube_subtitle_file_1')
        ->and($parts[1]['filename'])->toBe(basename(__FILE__))
        ->and(is_resource($parts[1]['contents']))->toBeTrue();
});

test('video uploads reject invalid array inputs instead of dropping or forwarding them', function (string $field, string $value): void {
    expect(fn (): UploadVideoData => UploadVideoData::fromArray([
        'user' => 'profile',
        'title' => 'Hello',
        'video' => 'https://example.com/video.mp4',
        'platform' => ['youtube'],
        'options' => ['youtube' => [$field => $value]],
    ]))->toThrow(InvalidArgumentException::class, $field);
})->with([
    'unknown privacy status' => ['privacyStatus', 'publik'],
    'invalid boolean' => ['embeddable', 'sometimes'],
]);

test('common upload data rejects an unknown destination alongside a valid one', function (): void {
    expect(fn (): CommonUploadData => CommonUploadData::fromArray([
        'user' => 'profile',
        'platform' => ['youtube', 'instgram'],
    ]))->toThrow(InvalidArgumentException::class, 'instgram');
});

test('the SDK exposes only the supported publishing destinations', function (): void {
    expect(array_column(Platform::cases(), 'value'))->toEqualCanonicalizing([
        'youtube', 'instagram', 'x', 'facebook', 'threads', 'tiktok', 'linkedin',
    ]);
});

test('common upload data validates required fields and dates', function (): void {
    expect(fn (): CommonUploadData => new CommonUploadData(user: '', platform: [Platform::X]))
        ->toThrow(InvalidArgumentException::class, 'user is required.')
        ->and(fn (): CommonUploadData => new CommonUploadData(user: 'profile', platform: []))
        ->toThrow(InvalidArgumentException::class, 'At least one platform is required.')
        ->and(fn (): CommonUploadData => new CommonUploadData(user: 'profile', platform: ['x']))
        ->toThrow(InvalidArgumentException::class, 'platform must contain Platform values.')
        ->and(fn (): CommonUploadData => new CommonUploadData(user: 'profile', platform: ['a' => Platform::X]))
        ->toThrow(InvalidArgumentException::class, 'platform must be a list.');

    expect(fn (): CommonUploadData => new CommonUploadData(
        user: 'profile',
        platform: [Platform::X],
        scheduled_date: 'invalid-date',
    ))->toThrow(InvalidArgumentException::class, 'scheduled_date must be a valid ISO 8601 date.')
        ->and(fn (): UploadDocumentData => new UploadDocumentData(
            document: __FILE__,
            user: 'profile',
            title: 'Document',
            platform: [Platform::LinkedIn],
            scheduled_date: 'invalid-date',
        ))->toThrow(InvalidArgumentException::class, 'scheduled_date must be a valid ISO 8601 date.');

    $scheduledDate = new DateTimeImmutable('+30 days', new DateTimeZone('UTC'));
    $scheduledPayload = new MultipartPayload;
    (new CommonUploadData(
        user: 'profile',
        platform: [Platform::X],
        title: 'Post',
        scheduled_date: $scheduledDate,
    ))->addForTextTo($scheduledPayload);

    $scheduledContents = array_column($scheduledPayload->all(), 'contents', 'name');

    expect($scheduledContents['scheduled_date'])->toBe($scheduledDate->format(DateTimeInterface::ATOM));
});

test('upload DTOs reject invalid media inputs during construction', function (): void {
    expect(fn (): UploadVideoData => new UploadVideoData(
        video: '',
        common: new CommonUploadData(user: 'profile', platform: [Platform::TikTok]),
    ))->toThrow(InvalidArgumentException::class, 'Invalid media for video.')
        ->and(fn (): UploadPhotosData => new UploadPhotosData(
            photos: [new stdClass],
            common: new CommonUploadData(user: 'profile', platform: [Platform::Instagram]),
        ))->toThrow(InvalidArgumentException::class, 'Invalid media for photos[].')
        ->and(fn (): UploadPhotosData => new UploadPhotosData(
            photos: [123],
            common: new CommonUploadData(user: 'profile', platform: [Platform::Instagram]),
        ))->toThrow(InvalidArgumentException::class, 'Invalid media for photos[].')
        ->and(fn (): UploadDocumentData => new UploadDocumentData(
            document: new stdClass,
            user: 'profile',
            title: 'Document',
            platform: [Platform::LinkedIn],
        ))->toThrow(InvalidArgumentException::class, 'Invalid media for document.');
});

test('document uploads include LinkedIn options in multipart payloads', function (): void {
    $payload = (new UploadDocumentData(
        document: 'https://example.com/document.pdf',
        user: 'profile',
        title: 'Document',
        platform: [Platform::LinkedIn],
        options: new PlatformOptions(linkedin: new LinkedInOptions(visibility: LinkedInVisibility::Public)),
    ))->toMultipart();

    expect(array_column($payload->all(), 'contents', 'name')['visibility'])->toBe('PUBLIC');
});

test('array factories convert exact platform names and reject others', function (): void {
    expect(CommonUploadData::fromArray(['user' => 'profile', 'platform' => ['instagram', Platform::TikTok]])->platform)
        ->toBe([Platform::Instagram, Platform::TikTok])
        ->and(fn (): CommonUploadData => CommonUploadData::fromArray(['user' => 'profile', 'platform' => [' instagram ']]))
        ->toThrow(InvalidArgumentException::class, 'Unsupported platform:  instagram .')
        ->and(fn (): CommonUploadData => CommonUploadData::fromArray(['user' => 'profile', 'platform' => [5]]))
        ->toThrow(InvalidArgumentException::class, 'Unsupported platform: int.');
});

test('upload data validates documented platform requirements', function (): void {
    expect(fn (): UploadTextData => new UploadTextData(
        common: new CommonUploadData(user: 'profile', platform: [Platform::X]),
    ))->toThrow(InvalidArgumentException::class, 'title is required for text uploads.')
        ->and((new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::X]),
            options: new PlatformOptions(x: new XOptions(x_article_title: 'An article headline')),
        ))->toArray())->toMatchArray([
            'common' => ['user' => 'profile', 'platform' => ['x']],
            'options' => ['x' => ['x_article_title' => 'An article headline']],
        ])
        ->and(fn (): UploadVideoData => new UploadVideoData(
            video: 'https://example.com/video.mp4',
            common: new CommonUploadData(user: 'profile', platform: [Platform::YouTube]),
        ))->toThrow(InvalidArgumentException::class, 'title is required for YouTube video uploads.')
        ->and(fn (): UploadPhotosData => new UploadPhotosData(
            photos: ['https://example.com/photo.jpg'],
            common: new CommonUploadData(user: 'profile', platform: [Platform::YouTube], title: 'Post'),
        ))->toThrow(InvalidArgumentException::class, 'YouTube is not supported for photo uploads.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::TikTok], title: 'Post'),
        ))->toThrow(InvalidArgumentException::class, 'tiktok is not supported for text uploads.');
});

test('upload data validates documented conditional constraints', function (): void {
    $scheduledDate = (new DateTimeImmutable('+30 days', new DateTimeZone('UTC')))->format(DateTimeInterface::ATOM);

    expect(fn (): CommonUploadData => new CommonUploadData(
        user: 'profile',
        platform: [Platform::X],
        scheduled_date: $scheduledDate,
        add_to_queue: true,
    ))->toThrow(InvalidArgumentException::class, 'scheduled_date cannot be used with add_to_queue.')
        ->and(fn (): YouTubeSubtitleData => new YouTubeSubtitleData(
            language: '',
            file: __FILE__,
        ))->toThrow(InvalidArgumentException::class, 'language is required for YouTube subtitles.')
        ->and(fn (): YouTubeSubtitleData => new YouTubeSubtitleData(
            language: 'en',
            file: '',
        ))->toThrow(InvalidArgumentException::class, 'file is required for YouTube subtitles.')
        ->and(fn (): YouTubeSubtitleData => new YouTubeSubtitleData(
            language: 'en',
            file: 'https://example.com/subtitles.vtt',
        ))->toThrow(InvalidArgumentException::class, 'YouTube subtitle files must be uploaded files or local file paths.')
        ->and(fn (): UploadVideoData => new UploadVideoData(
            video: 'https://example.com/video.mp4',
            common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Post'),
            options: new PlatformOptions(x: new XOptions(quote_tweet_id: 'tweet-123')),
        ))->toThrow(InvalidArgumentException::class, 'quote_tweet_id cannot be used with X video uploads.')
        ->and(fn (): UploadPhotosData => new UploadPhotosData(
            photos: ['https://example.com/photo.jpg'],
            common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Post'),
            options: new PlatformOptions(x: new XOptions(quote_tweet_id: 'tweet-123')),
        ))->toThrow(InvalidArgumentException::class, 'quote_tweet_id cannot be used with X photo uploads.')
        ->and(fn (): UploadVideoData => new UploadVideoData(
            video: 'https://example.com/video.mp4',
            common: new CommonUploadData(user: 'profile', platform: [Platform::YouTube], title: 'Post'),
            options: new PlatformOptions(
                youtube: new YouTubeOptions(
                    allowedCountries: 'US',
                    blockedCountries: 'CA',
                ),
            ),
        ))->toThrow(InvalidArgumentException::class, 'allowedCountries and blockedCountries cannot be used together.')
        ->and(fn (): UploadVideoData => new UploadVideoData(
            video: 'https://example.com/video.mp4',
            common: new CommonUploadData(user: 'profile', platform: [Platform::Instagram], title: 'Post'),
            options: new PlatformOptions(instagram: new InstagramOptions(media_type: InstagramMediaType::Image)),
        ))->toThrow(InvalidArgumentException::class, 'Invalid media type for Instagram video uploads.')
        ->and(fn (): UploadVideoData => new UploadVideoData(
            video: 'https://example.com/video.mp4',
            common: new CommonUploadData(user: 'profile', platform: [Platform::Instagram], title: 'Post'),
            options: new PlatformOptions(instagram: new InstagramOptions(cover_image: 'https://example.com/cover.jpg')),
        ))->toThrow(InvalidArgumentException::class, 'URLs must use cover_url instead of cover_image for Instagram video uploads.')
        ->and(fn (): UploadVideoData => new UploadVideoData(
            video: 'https://example.com/video.mp4',
            common: new CommonUploadData(user: 'profile', platform: [Platform::TikTok], title: 'Post'),
            options: new PlatformOptions(tiktok: new TikTokOptions(tiktok_cover_image: 'https://example.com/cover.jpg')),
        ))->toThrow(InvalidArgumentException::class, 'URLs must use tiktok_cover_image_url instead of tiktok_cover_image.')
        ->and(fn (): UploadVideoData => new UploadVideoData(
            video: 'https://example.com/video.mp4',
            common: new CommonUploadData(user: 'profile', platform: [Platform::LinkedIn], title: 'Post'),
            options: new PlatformOptions(linkedin: new LinkedInOptions(linkedin_subtitles: 'https://example.com/subtitles.srt')),
        ))->toThrow(InvalidArgumentException::class, 'URLs must use linkedin_subtitles_url instead of linkedin_subtitles.')
        ->and(fn (): UploadPhotosData => new UploadPhotosData(
            photos: ['https://example.com/photo.jpg'],
            common: new CommonUploadData(user: 'profile', platform: [Platform::Instagram], title: 'Post'),
            options: new PlatformOptions(instagram: new InstagramOptions(media_type: InstagramMediaType::Reels)),
        ))->toThrow(InvalidArgumentException::class, 'Invalid media type for Instagram photo uploads.')
        ->and(fn (): UploadVideoData => new UploadVideoData(
            video: 'https://example.com/video.mp4',
            common: new CommonUploadData(user: 'profile', platform: [Platform::Facebook], title: 'Post'),
            options: new PlatformOptions(facebook: new FacebookOptions(facebook_media_type: FacebookMediaType::Posts)),
        ))->toThrow(InvalidArgumentException::class, 'Invalid media type for Facebook video uploads.')
        ->and(fn (): UploadPhotosData => new UploadPhotosData(
            photos: ['https://example.com/photo.jpg'],
            common: new CommonUploadData(user: 'profile', platform: [Platform::Facebook], title: 'Post'),
            options: new PlatformOptions(facebook: new FacebookOptions(facebook_media_type: FacebookMediaType::Reels)),
        ))->toThrow(InvalidArgumentException::class, 'Invalid media type for Facebook photo uploads.')
        ->and(fn (): UploadPhotosData => new UploadPhotosData(
            photos: ['https://example.com/photo.jpg'],
            common: new CommonUploadData(user: 'profile', platform: [Platform::LinkedIn], title: 'Post'),
            options: new PlatformOptions(linkedin: new LinkedInOptions(visibility: LinkedInVisibility::Connections)),
        ))->not->toThrow(InvalidArgumentException::class)
        ->and(fn (): UploadPhotosData => new UploadPhotosData(
            photos: ['https://example.com/photo.jpg'],
            common: new CommonUploadData(user: 'profile', platform: [Platform::LinkedIn], title: 'Post'),
            options: PlatformOptions::fromArray(['linkedin' => ['visibility' => 'INVALID']]),
        ))->toThrow(
            InvalidArgumentException::class,
            'Invalid visibility.'
        )
        ->and(fn (): UploadDocumentData => new UploadDocumentData(
            document: 'https://example.com/document.pdf',
            user: 'profile',
            title: 'Document',
            platform: [Platform::LinkedIn],
            options: PlatformOptions::fromArray(['linkedin' => ['visibility' => 'INVALID']]),
        ))->toThrow(
            InvalidArgumentException::class,
            'Invalid visibility.'
        )
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Post'),
            options: new PlatformOptions(
                x: new XOptions(
                    quote_tweet_id: 'tweet-123',
                    card_uri: 'card',
                ),
            ),
        ))->toThrow(InvalidArgumentException::class, 'quote_tweet_id, card_uri, direct_message_deep_link, and poll_options are mutually exclusive for X text uploads.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Post'),
            options: new PlatformOptions(
                x: new XOptions(
                    poll_options: ['yes', 'no'],
                    x_article_title: 'Article',
                ),
            ),
        ))->toThrow(InvalidArgumentException::class, 'x_article_title cannot be combined with poll_options, quote_tweet_id, reply_to_id, card_uri, or direct_message_deep_link.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Post'),
            options: new PlatformOptions(x: new XOptions(x_article_body: 'Body')),
        ))->toThrow(InvalidArgumentException::class, 'x_article_body, x_article_content_state, x_article_draft, and x_article_cover_media require x_article_title.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Post'),
            options: new PlatformOptions(x: new XOptions(poll_duration: 'soon')),
        ))->toThrow(InvalidArgumentException::class, 'poll_duration must be an integer.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Post'),
            options: new PlatformOptions(x: new XOptions(poll_reply_settings: XReplySettings::Following)),
        ))->toThrow(InvalidArgumentException::class, 'poll_reply_settings requires poll_options.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Post'),
            options: new PlatformOptions(x: new XOptions(exclude_reply_user_ids: ['user-1'])),
        ))->toThrow(InvalidArgumentException::class, 'exclude_reply_user_ids requires reply_to_id.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::LinkedIn], title: 'Post'),
            options: new PlatformOptions(linkedin: new LinkedInOptions(linkedin_poll_options: ['Yes'])),
        ))->toThrow(InvalidArgumentException::class, 'linkedin_poll_question is required when linkedin_poll_options is set.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::LinkedIn], title: 'Post'),
            options: new PlatformOptions(linkedin: new LinkedInOptions(linkedin_poll_question: 'Question?')),
        ))->toThrow(InvalidArgumentException::class, 'linkedin_poll_options is required when linkedin_poll_question is set.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::LinkedIn], title: 'Post'),
            options: new PlatformOptions(
                linkedin: new LinkedInOptions(
                    linkedin_link_url: 'https://example.com',
                    linkedin_poll_question: 'Question?',
                    linkedin_poll_options: ['Yes', 'No'],
                ),
            ),
        ))->toThrow(InvalidArgumentException::class, 'LinkedIn polls cannot be combined with link previews.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::Facebook], title: 'Post'),
            options: new PlatformOptions(facebook: new FacebookOptions(facebook_call_to_action: ['type' => 'SHOP_NOW'])),
        ))->toThrow(InvalidArgumentException::class, 'facebook_call_to_action requires facebook_link_url or link_url.')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: new CommonUploadData(user: 'profile', platform: [Platform::Threads], title: 'Post'),
            options: new PlatformOptions(threads: new ThreadsOptions(threads_reply_control: 'moderators_only')),
        ))->toThrow(InvalidArgumentException::class, 'Invalid threads_reply_control value.')
        ->and(fn (): UploadVideoData => new UploadVideoData(
            video: 'https://example.com/video.mp4',
            common: new CommonUploadData(user: 'profile', platform: [Platform::TikTok], title: 'Post'),
            options: new PlatformOptions(tiktok: new TikTokOptions(tiktok_location_id: 'location-123')),
        ))->toThrow(InvalidArgumentException::class, 'tiktok_location_name is required when tiktok_location_id is set.');
});

test('platform option validators cover Threads and LinkedIn poll edge cases', function (): void {
    expect(LinkedInOptions::fromArray(['linkedin_poll_duration' => 3])->linkedin_poll_duration)->toBe(3)
        ->and(LinkedInOptions::fromArray(['linkedin_poll_duration' => ' '])->linkedin_poll_duration)->toBeNull();

    expect((new UploadTextData(
        common: new CommonUploadData(user: 'profile', platform: [Platform::Threads], title: 'Post'),
        options: new PlatformOptions(threads: new ThreadsOptions(threads_poll_options: ['Yes', 'No'])),
    ))->toArray()['options']['threads']['threads_poll_options'])->toBe(['Yes', 'No']);
});

test('LinkedIn poll durations preserve named and numeric API values', function (): void {
    expect((new LinkedInOptions(linkedin_poll_duration: LinkedInPollDuration::ThreeDays))->toArray())
        ->toHaveKey('linkedin_poll_duration', 'THREE_DAYS')
        ->and(LinkedInOptions::fromArray(['linkedin_poll_duration' => 'FOURTEEN_DAYS'])->toArray())
        ->toHaveKey('linkedin_poll_duration', 'FOURTEEN_DAYS')
        ->and(LinkedInOptions::fromArray(['linkedin_poll_duration' => '3'])->toArray())
        ->toHaveKey('linkedin_poll_duration', 3);
});

test('LinkedIn poll duration validates documented values', function (): void {
    $common = new CommonUploadData(user: 'profile', platform: [Platform::LinkedIn], title: 'Poll');
    $options = new PlatformOptions(
        linkedin: new LinkedInOptions(
            linkedin_poll_question: 'Which option?',
            linkedin_poll_options: ['One', 'Two'],
            linkedin_poll_duration: 'THREE_DAYS',
        ),
    );

    $parts = (new UploadTextData(common: $common, options: $options))->toMultipart()->all();

    expect(array_column($parts, 'contents', 'name')['linkedin_poll_duration'])->toBe('THREE_DAYS')
        ->and(fn (): UploadTextData => new UploadTextData(
            common: $common,
            options: new PlatformOptions(linkedin: new LinkedInOptions(linkedin_poll_duration: 'TWO_DAYS')),
        ))->toThrow(InvalidArgumentException::class, 'linkedin_poll_duration must be one of ONE_DAY, THREE_DAYS, SEVEN_DAYS, FOURTEEN_DAYS, 1, 3, 7, or 14.');
});

test('YouTube retry timing distinguishes automatic rescheduling from a quota reset', function (): void {
    $limit = ['error_code' => 'youtube_project_daily_upload_limit'];
    $deferred = StatusResponse::fromArray(['results' => [$limit + [
        'retry_at' => '2026-12-23T08:23:00+00:00',
        'retry_after' => '2026-12-23T08:00:00Z',
    ]]])->results[0];
    $failed = StatusResponse::fromArray(['results' => [$limit + ['retry_after' => 0]]])->results[0];

    expect($deferred->retry_at)->toBe('2026-12-23T08:23:00+00:00')
        ->and($deferred->retry_after)->toBe('2026-12-23T08:00:00Z')
        ->and($failed->retry_at)->toBeNull()
        ->and($failed->retry_after)->toBe(0)
        ->and($failed->retry_after_seconds)->toBeNull();
});
