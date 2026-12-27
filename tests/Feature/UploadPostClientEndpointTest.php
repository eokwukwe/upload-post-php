<?php

declare(strict_types=1);

use Illuminate\Http\Client\Factory as HttpFactory;
use Softgeng\UploadPost\Data\AnalyticsQueryData;
use Softgeng\UploadPost\Data\CommentActionData;
use Softgeng\UploadPost\Data\CommentQueryData;
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\CreateCommentData;
use Softgeng\UploadPost\Data\DeleteCommentData;
use Softgeng\UploadPost\Data\EditPostData;
use Softgeng\UploadPost\Data\GenerateJwtData;
use Softgeng\UploadPost\Data\HistoryQueryData;
use Softgeng\UploadPost\Data\NotificationConfigData;
use Softgeng\UploadPost\Data\Responses\AudienceResponse;
use Softgeng\UploadPost\Data\Responses\CachedPostAnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\CreateCommentResponse;
use Softgeng\UploadPost\Data\Responses\InstagramPublishingLimitResponse;
use Softgeng\UploadPost\Data\Responses\PlatformMetricsResponse;
use Softgeng\UploadPost\Data\Responses\PostAnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\ThreadsPublishingLimitResponse;
use Softgeng\UploadPost\Data\Responses\TikTokLocationsResponse;
use Softgeng\UploadPost\Data\Responses\TikTokMusicSearchResponse;
use Softgeng\UploadPost\Data\Responses\TikTokPublishingSettingsResponse;
use Softgeng\UploadPost\Data\Responses\TikTokTrendingMusicResponse;
use Softgeng\UploadPost\Data\Responses\TotalImpressionsResponse;
use Softgeng\UploadPost\Data\Responses\YouTubeThumbnailResponse;
use Softgeng\UploadPost\Data\ScheduledPostsQueryData;
use Softgeng\UploadPost\Data\UploadDocumentData;
use Softgeng\UploadPost\Data\UploadPhotosData;
use Softgeng\UploadPost\Data\UploadVideoData;
use Softgeng\UploadPost\Data\WebhookDeliveriesQueryData;
use Softgeng\UploadPost\Enums\BenchmarkCategory;
use Softgeng\UploadPost\Enums\CommentAction;
use Softgeng\UploadPost\Enums\HistoryStatus;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\PostAction;
use Softgeng\UploadPost\Enums\QueueSlotsMode;
use Softgeng\UploadPost\Enums\ScheduledPostType;
use Softgeng\UploadPost\Enums\TikTokMusicDateRange;
use Softgeng\UploadPost\Enums\TotalImpressionsMetric;
use Softgeng\UploadPost\Enums\TotalImpressionsPeriod;
use Softgeng\UploadPost\Enums\WebhookEvent;
use Softgeng\UploadPost\Enums\WeekStartDay;
use Softgeng\UploadPost\Enums\YouTubeLicense;
use Softgeng\UploadPost\Support\UploadPostConfig;
use Softgeng\UploadPost\UploadPostClient;

function uploadPostClientWithFake(HttpFactory $http, array $payload = []): UploadPostClient
{
    $http->fake([
        '*' => $http->response([
            'request_id' => 'req_123',
            'job_id' => 'job_123',
            'status' => 'ok',
            'message' => 'done',
            'data' => [['id' => 1]],
            'media' => [['id' => 1]],
            'comments' => [['id' => 1]],
            'history' => [['id' => 1]],
            'scheduled_posts' => [['id' => 1]],
            'pages' => [[
                'id' => '109876543210987',
                'name' => 'My Business Page',
                'picture' => 'https://url.to/profile/picture.jpg',
                'account_id' => '1234567890123456',
            ]],
            'selected_page_id' => '109876543210987',
            'selected_page_name' => 'My Business Page',
            'facebook_page_id' => '109876543210987',
            'facebook_page_name' => 'My Business Page',
            'linkedin_page_id' => '1234567890123456',
            'linkedin_page_name' => 'My Business Page',
            'queue_settings' => [
                'timezone' => 'America/New_York',
                'slots' => [
                    ['hour' => 9, 'minute' => 0],
                    ['hour' => 12, 'minute' => 0],
                ],
                'days_of_week' => [0, 1, 2, 3, 4],
                'max_posts_per_slot' => 3,
                'full_slots' => ['2026-01-01T14:00:00+00:00'],
            ],
            'timezone' => 'America/New_York',
            'max_posts_per_slot' => 3,
            'slots' => [[
                'datetime_utc' => '2026-01-01T14:00:00+00:00',
                'datetime_local' => '2026-01-01T09:00:00-05:00',
                'available' => true,
                'post_count' => 0,
                'max_posts_per_slot' => 3,
                'is_full' => false,
                'manually_full' => false,
            ]],
            'next_available' => '2026-01-01T14:00:00+00:00',
            'full_slots' => ['2026-01-01T14:00:00+00:00'],
            'next_slot' => [
                'datetime_utc' => '2026-01-01T14:00:00+00:00',
                'datetime_local' => '2026-01-01T09:00:00-05:00',
                'timezone' => 'America/New_York',
            ],
            'success' => true,
            'preferences' => ['weekStartDay' => 1],
            'notifications' => [
                'channels' => ['webhook' => true],
                'webhook_url' => 'https://example.com/webhook',
                'webhook_secret' => 'whsec_test',
                'webhook_events' => ['upload_completed' => true],
            ],
            'profiles' => [['username' => 'profile', 'display_name' => 'Acme Corp']],
            'profile' => ['username' => 'profile', 'platforms' => ['instagram']],
            'access_url' => 'https://app.upload-post.com/connect?token=jwt_123',
            'duration' => '48h',
            ...$payload,
        ], 200),
    ]);

    return new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $http);
}

/** @return array<string, mixed> */
function requestQuery(string $url): array
{
    $query = [];
    parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

    return $query;
}

it('calls TikTok music and location endpoints with documented query parameters', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http);

    expect($client->getTikTokTrendingMusic('profile', 'HIP_HOP/RAP', 'ES', TikTokMusicDateRange::ThirtyDays))->toBeInstanceOf(TikTokTrendingMusicResponse::class)
        ->and($client->searchTikTokMusic('profile', 'neon', 'POP', 'US', TikTokMusicDateRange::SevenDays, 5))->toBeInstanceOf(TikTokMusicSearchResponse::class)
        ->and($client->getTikTokLocations('profile', 'Museo del Prado'))->toBeInstanceOf(TikTokLocationsResponse::class);

    $http->assertSent(fn ($request): bool => $request->method() === 'GET'
        && str_contains((string) $request->url(), '/uploadposts/tiktok/music/trending')
        && requestQuery((string) $request->url()) === [
            'user' => 'profile',
            'genre' => 'HIP_HOP/RAP',
            'country_code' => 'ES',
            'date_range' => '30DAY',
        ]);
    $http->assertSent(fn ($request): bool => $request->method() === 'GET'
        && str_contains((string) $request->url(), '/uploadposts/tiktok/music/search')
        && requestQuery((string) $request->url()) === [
            'user' => 'profile',
            'q' => 'neon',
            'genre' => 'POP',
            'country_code' => 'US',
            'date_range' => '7DAY',
            'limit' => '5',
        ]);
    $http->assertSent(fn ($request): bool => $request->method() === 'GET'
        && str_contains((string) $request->url(), '/uploadposts/tiktok/locations')
        && requestQuery((string) $request->url()) === [
            'user' => 'profile',
            'q' => 'Museo del Prado',
        ]);
});

it('calls the current-platform helper endpoints', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http);

    expect($client->getTikTokPublishingSettings('profile'))->toBeInstanceOf(TikTokPublishingSettingsResponse::class)
        ->and($client->getInstagramPublishingLimit('profile', true))->toBeInstanceOf(InstagramPublishingLimitResponse::class)
        ->and($client->getThreadsPublishingLimit('profile', true))->toBeInstanceOf(ThreadsPublishingLimitResponse::class)
        ->and($client->getAudience(Platform::TikTok, 'profile', '2026-08-01', '2026-08-30', BenchmarkCategory::EducationAndTraining))->toBeInstanceOf(AudienceResponse::class)
        ->and($client->setYouTubeThumbnail('profile', 'video-1', thumbnail_url: 'https://example.com/thumb.jpg'))->toBeInstanceOf(YouTubeThumbnailResponse::class)
        ->and($client->setYouTubeThumbnail('profile', 'video-2', thumbnail: __FILE__))->toBeInstanceOf(YouTubeThumbnailResponse::class)
        ->and($client->setYouTubeThumbnail('profile', 'video-3', thumbnail_url: ' '))->toBeInstanceOf(YouTubeThumbnailResponse::class)
        ->and($client->getAudience(Platform::TikTok, 'profile', ' ', ''))->toBeInstanceOf(AudienceResponse::class);

    $http->assertSent(fn ($request): bool => str_contains((string) $request->url(), '/uploadposts/audience')
        && requestQuery((string) $request->url()) === ['platform' => 'tiktok', 'user' => 'profile']);

    $http->assertSent(fn ($request): bool => $request->method() === 'GET'
        && str_contains((string) $request->url(), '/uploadposts/tiktok/settings')
        && requestQuery((string) $request->url()) === ['user' => 'profile']);
    $http->assertSent(fn ($request): bool => $request->method() === 'GET'
        && str_contains((string) $request->url(), '/uploadposts/instagram/publishing_limit')
        && requestQuery((string) $request->url()) === ['user' => 'profile', 'refresh' => 'true']);
    $http->assertSent(fn ($request): bool => $request->method() === 'GET'
        && str_contains((string) $request->url(), '/uploadposts/threads/publishing_limit')
        && requestQuery((string) $request->url()) === ['user' => 'profile', 'refresh' => 'true']);
    $http->assertSent(fn ($request): bool => $request->method() === 'GET'
        && str_contains((string) $request->url(), '/uploadposts/audience')
        && requestQuery((string) $request->url()) === [
            'platform' => 'tiktok',
            'user' => 'profile',
            'start_date' => '2026-08-01',
            'end_date' => '2026-08-30',
            'benchmark_category' => 'EDUCATION_AND_TRAINING',
        ]);
    $http->assertSent(fn ($request): bool => $request->method() === 'POST'
        && str_contains((string) $request->url(), '/uploadposts/youtube/thumbnail')
        && $request->data() === [
            'user' => 'profile',
            'video_id' => 'video-1',
            'thumbnail_url' => 'https://example.com/thumb.jpg',
        ]);
    $http->assertSent(fn ($request): bool => str_contains((string) $request->url(), '/uploadposts/youtube/thumbnail')
        && $request->data() === ['user' => 'profile', 'video_id' => 'video-3']);
});

it('validates helper endpoint identifiers and file-only thumbnails', function (): void {
    $client = uploadPostClientWithFake(new HttpFactory);

    expect(fn (): mixed => $client->getTikTokPublishingSettings(' '))
        ->toThrow(InvalidArgumentException::class, 'user is required.')
        ->and(fn (): mixed => $client->renameUser(' ', 'Acme'))
        ->toThrow(InvalidArgumentException::class, 'username is required.')
        ->and(fn (): mixed => $client->disconnectSocialAccount('', Platform::X))
        ->toThrow(InvalidArgumentException::class, 'profile_username is required.')
        ->and(fn (): mixed => $client->setYouTubeThumbnail('profile', 'video-1', thumbnail: 'https://example.com/thumb.jpg'))
        ->toThrow(InvalidArgumentException::class, 'thumbnail must be a local file input; use thumbnail_url for URLs.');
});

it('reads cached post analytics with the documented query', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http, [
        'success' => true,
        'profile_username' => 'profile',
        'platform' => null,
        'since' => '2026-06-28',
        'until' => '2026-07-28',
        'source' => 'snapshot_cache',
        'posts' => [[
            'post_id' => 'uAAYuyTX4P0',
            'platform' => 'youtube',
            'date' => '2026-07-28',
            'captured_at' => '2026-07-28T11:17:06.901000',
            'metrics' => ['views' => 412, 'favorites' => 0, 'average_view_percentage' => 41.5],
            'post_url' => null,
            'original_publish_id' => 'v_pub_1',
        ], 'invalid'],
        'limit' => 50,
        'next_cursor' => 'eyJkIjoi',
        'has_more' => true,
        'cached_posts_in_range' => 128,
        'published_posts_in_range' => null,
    ]);

    $response = $client->getCachedPostAnalytics('profile', Platform::YouTube, 50, 'abc', '2026-06-28', '2026-07-28');
    $post = $response->posts[0];

    expect($response->platform)->toBeNull()
        ->and($response->source)->toBe('snapshot_cache')
        ->and($response->posts)->toHaveCount(1)
        ->and([$post->post_id, $post->platform, $post->captured_at, $post->original_publish_id])->toBe(['uAAYuyTX4P0', 'youtube', '2026-07-28T11:17:06.901000', 'v_pub_1'])
        ->and([$post->metrics?->views, $post->metrics?->favorites, $post->metrics?->average_view_percentage])->toBe([412, 0, 41.5])
        ->and($post->post_url)->toBeNull()
        ->and([$response->limit, $response->next_cursor, $response->has_more])->toBe([50, 'eyJkIjoi', true])
        ->and($response->cached_posts_in_range)->toBe(128)
        ->and($response->published_posts_in_range)->toBeNull()
        ->and($client->getCachedPostAnalytics('profile'))->toBeInstanceOf(CachedPostAnalyticsResponse::class)
        ->and(fn (): mixed => $client->getCachedPostAnalytics(' '))->toThrow(InvalidArgumentException::class, 'user is required.');

    $http->assertSent(fn ($request): bool => $request->method() === 'GET'
        && str_contains((string) $request->url(), '/uploadposts/post-analytics/cached?')
        && requestQuery((string) $request->url()) === ['user' => 'profile', 'platform' => 'youtube', 'limit' => '50', 'cursor' => 'abc', 'since' => '2026-06-28', 'until' => '2026-07-28']);
    $http->assertSent(fn ($request): bool => requestQuery((string) $request->url()) === ['user' => 'profile']);
    $http->assertSentCount(2);
});

it('calls upload endpoints', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http);

    $common = new CommonUploadData(user: 'profile', platform: [Platform::TikTok], title: 'Post');

    expect($client->uploadVideo(new UploadVideoData(
        video: 'https://example.com/video.mp4',
        common: $common,
    ))->request_id)->toBe('req_123')
        ->and($client->uploadPhotos(new UploadPhotosData(
            photos: ['https://example.com/photo.jpg'],
            common: $common,
        ))->request_id)->toBe('req_123')
        ->and($client->uploadDocument(new UploadDocumentData(
            document: 'https://example.com/deck.pdf',
            user: 'profile',
            title: 'Deck',
            platform: [Platform::LinkedIn],
        ))->request_id)->toBe('req_123');

    $http->assertSent(fn ($request): bool => $request->method() === 'POST' && str_ends_with((string) $request->url(), '/upload'));
    $http->assertSent(fn ($request): bool => $request->method() === 'POST' && str_ends_with((string) $request->url(), '/upload_photos'));
    $http->assertSent(fn ($request): bool => $request->method() === 'POST' && str_ends_with((string) $request->url(), '/upload_document'));
});

it('calls status history analytics and media endpoints', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http);

    expect($client->getStatus('req_123')->request_id)->toBe('req_123')
        ->and($client->getJobStatus('job_123')->job_id)->toBe('job_123')
        ->and($client->getHistory(page: 2, limit: 50)->history[0]->raw)->toBe(['id' => 1])
        ->and($client->getAnalytics('profile', new AnalyticsQueryData(platforms: [Platform::Instagram, Platform::Facebook], page_id: '1', days: 30))->get('status'))->toBe('ok')
        ->and($client->getTotalImpressions('profile', period: TotalImpressionsPeriod::LastWeek))->toBeInstanceOf(TotalImpressionsResponse::class)
        ->and($client->getTotalImpressions(
            'profile',
            date: ' ',
            start_date: '2026-01-01',
            end_date: '2026-01-31',
            platform: [Platform::YouTube, Platform::TikTok],
            breakdown: false,
            metrics: [TotalImpressionsMetric::Likes, TotalImpressionsMetric::ProfileViews],
        ))->toBeInstanceOf(TotalImpressionsResponse::class)
        ->and($client->getPostAnalytics('req_123', Platform::YouTube))->toBeInstanceOf(PostAnalyticsResponse::class)
        ->and($client->getPostAnalyticsByPlatformId('post_123', Platform::Instagram, 'profile'))->toBeInstanceOf(PostAnalyticsResponse::class)
        ->and($client->getPlatformMetrics())->toBeInstanceOf(PlatformMetricsResponse::class)
        ->and($client->getMedia(Platform::LinkedIn, 'profile', limit: 20, page_urn: 'urn:li:organization:12345')->media[0]->id)->toBe('1')
        ->and($client->getMedia(Platform::Instagram, 'profile', cursor: 'next-page')->media[0]->id)->toBe('1')
        ->and($client->getMedia(Platform::LinkedIn, 'profile', cursor: ' ', page_urn: '1')->media[0]->id)->toBe('1');

    $client->getHistory(new HistoryQueryData(
        status: HistoryStatus::Failed,
        external_id: 'external-123',
    ));
    expect(fn (): mixed => $client->getHistory(new HistoryQueryData(page: 1), 10))
        ->toThrow(InvalidArgumentException::class, 'Pass limit inside HistoryQueryData.');

    $http->assertSent(
        fn ($request): bool => str_contains((string) $request->url(), '/uploadposts/status?request_id=req_123')
    );
    $http->assertSent(
        fn ($request): bool => str_contains((string) $request->url(), '/analytics/profile?platforms=instagram')
            && str_contains((string) $request->url(), 'days=30')
    );
    $http->assertSent(
        fn ($request): bool => str_contains((string) $request->url(), '/uploadposts/post-analytics/req_123?platform=youtube')
    );
    $http->assertSent(
        fn ($request): bool => str_contains((string) $request->url(), '/uploadposts/post-analytics?')
            && requestQuery((string) $request->url()) === ['platform_post_id' => 'post_123', 'platform' => 'instagram', 'user' => 'profile']
    );
    $http->assertSent(
        fn ($request): bool => str_contains((string) $request->url(), '/uploadposts/total-impressions/profile?')
            && requestQuery((string) $request->url()) === ['period' => 'last_week']
    );
    $http->assertSent(
        fn ($request): bool => str_contains((string) $request->url(), '/uploadposts/total-impressions/profile?')
            && requestQuery((string) $request->url()) === [
                'start_date' => '2026-01-01',
                'end_date' => '2026-01-31',
                'platform' => 'youtube,tiktok',
                'breakdown' => 'false',
                'metrics' => 'likes,profileViews',
            ]
    );
    $http->assertSent(
        fn ($request): bool => str_contains((string) $request->url(), '/uploadposts/media?')
            && requestQuery((string) $request->url()) === ['platform' => 'linkedin', 'user' => 'profile', 'limit' => '20', 'page_urn' => 'urn:li:organization:12345']
    );
    $http->assertSent(
        fn ($request): bool => str_contains((string) $request->url(), '/uploadposts/media?')
            && requestQuery((string) $request->url()) === ['platform' => 'instagram', 'user' => 'profile', 'cursor' => 'next-page']
    );
    $http->assertSent(
        fn ($request): bool => str_contains((string) $request->url(), '/uploadposts/history')
            && requestQuery((string) $request->url()) === [
                'status' => 'failed',
                'external_id' => 'external-123',
            ]
    );
});

it('calls scheduling and user endpoints', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http);
    $scheduledEditDate = (new DateTimeImmutable('now', new DateTimeZone('UTC')))->modify('+30 days')->format(DateTimeInterface::ATOM);

    expect($client->listScheduled()->scheduled_posts[0]->raw)->toBe(['id' => 1])
        ->and($client->listScheduled(new ScheduledPostsQueryData(
            profile_username: 'profile',
            from: '2026-01-01T00:00:00Z',
            limit: 10,
            offset: 20,
        ))->scheduled_posts[0]->raw)->toBe(['id' => 1])
        ->and($client->cancelScheduled('job_123')->get('status'))->toBe('ok')
        ->and($client->editScheduled('job_123', $scheduledEditDate, 'UTC', 'Updated title', 'Updated caption')->get('status'))->toBe('ok')
        ->and($client->listUsers()->profiles[0]->display_name)->toBe('Acme Corp')
        ->and($client->getUser('profile')->profile?->username)->toBe('profile')
        ->and($client->getUser('profile')->profile?->raw['platforms'])->toBe(['instagram'])
        ->and($client->createUser('profile', 'Acme Corp')->profile?->username)->toBe('profile')
        ->and($client->createUser('second', ' ')->success)->toBeTrue()
        ->and($client->createUser('third', ' Acme ')->success)->toBeTrue()
        ->and($client->deleteUser('profile')->get('status'))->toBe('ok')
        ->and($client->renameUser('profile', 'Acme Corp')->profile?->username)->toBe('profile')
        ->and($client->renameUser('profile', null)->success)->toBeTrue()
        ->and($client->disconnectSocialAccount('profile', Platform::Instagram)->message)->toBe('done')
        ->and($client->generateJwt(new GenerateJwtData(username: 'profile', platforms: [Platform::X]))->access_url)->toBe('https://app.upload-post.com/connect?token=jwt_123')
        ->and($client->validateJwt('jwt_123')->profile?->username)->toBe('profile')
        ->and($client->getUserPreferences()->preferences?->weekStartDay)->toBe(WeekStartDay::Monday)
        ->and($client->updateUserPreferences(WeekStartDay::Sunday)->success)->toBeTrue()
        ->and($client->getNotificationConfig()->notifications?->channels['webhook'] ?? null)->toBeTrue()
        ->and($client->getNotificationConfig()->notifications?->webhook_url)->toBe('https://example.com/webhook')
        ->and($client->getNotificationConfig()->notifications?->webhook_secret)->toBe('whsec_test')
        ->and($client->configureNotifications(new NotificationConfigData(
            channels: ['webhook' => true],
            webhook_url: 'https://example.com/webhook',
            webhook_events: ['upload_completed' => true],
        ))->notifications?->webhook_url)->toBe('https://example.com/webhook')
        ->and($client->configureWebhook('https://example.com/webhook', [
            WebhookEvent::SocialAccountConnected->value => false,
        ])->success)->toBeTrue();
    $client->deleteNotificationConfig();

    $http->assertSent(
        fn ($request): bool => $request->method() === 'PATCH'
            && str_contains((string) $request->url(), '/uploadposts/schedule/job_123')
            && $request['scheduled_date'] === $scheduledEditDate
            && $request['timezone'] === 'UTC'
            && $request['title'] === 'Updated title'
            && $request['caption'] === 'Updated caption'
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'GET'
            && str_contains((string) $request->url(), '/uploadposts/schedule')
            && requestQuery((string) $request->url()) === [
                'profile_username' => 'profile',
                'from' => '2026-01-01T00:00:00Z',
                'limit' => '10',
                'offset' => '20',
            ]
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST' && str_ends_with((string) $request->url(), '/uploadposts/users/generate-jwt')
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST' && str_ends_with((string) $request->url(), '/uploadposts/users')
            && $request->data() === ['username' => 'profile', 'display_name' => 'Acme Corp']
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST' && str_ends_with((string) $request->url(), '/uploadposts/users')
            && $request->data() === ['username' => 'second']
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST' && str_ends_with((string) $request->url(), '/uploadposts/users')
            && $request->data() === ['username' => 'third', 'display_name' => ' Acme ']
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'PATCH' && str_ends_with((string) $request->url(), '/uploadposts/users/profile')
            && $request->data() === ['display_name' => 'Acme Corp']
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'PATCH' && str_ends_with((string) $request->url(), '/uploadposts/users/profile')
            && $request->data() === ['display_name' => null]
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'DELETE' && str_ends_with((string) $request->url(), '/uploadposts/users/social')
            && $request->data() === ['profile_username' => 'profile', 'social_platform' => 'instagram']
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST' && str_ends_with((string) $request->url(), '/uploadposts/users/preferences')
            && $request->data() === ['weekStartDay' => 0]
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'GET'
            && str_ends_with((string) $request->url(), '/uploadposts/users/validate-jwt')
            && $request->hasHeader('Authorization', 'Bearer jwt_123')
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'GET' && str_ends_with((string) $request->url(), '/uploadposts/users/profile')
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'GET'
            && str_ends_with((string) $request->url(), '/uploadposts/users/notifications')
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'DELETE'
            && str_ends_with((string) $request->url(), '/uploadposts/users/notifications')
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST'
            && str_ends_with((string) $request->url(), '/uploadposts/users/notifications')
            && isset($request['channels']['webhook'])
            && $request['channels']['webhook'] === true
            && $request['webhook_url'] === 'https://example.com/webhook'
            && isset($request['webhook_events']['upload_completed'])
            && $request['webhook_events'] === ['upload_completed' => true]
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST'
            && str_ends_with((string) $request->url(), '/uploadposts/users/notifications')
            && ($request->data()['webhook_events'] ?? null) === ['social_account_connected' => false]
    );
});

it('calls account billing and webhook endpoints', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http);

    $client->getCurrentUser();
    $client->getAutoUpgrade();
    $client->updateAutoUpgrade(false);
    $client->sendTestNotification();
    $client->rotateWebhookSecret();
    $client->getProfileWebhook('acme');
    $client->configureProfileWebhook('acme', 'https://acme.example.com/hook');
    $client->configureProfileWebhook('acme', 'https://acme.example.com/hook', [WebhookEvent::UploadCompleted]);
    $client->configureProfileWebhook('reset', 'https://acme.example.com/hook', null);
    $client->deleteProfileWebhook('acme');
    $client->listWebhookDeliveries();
    $client->listWebhookDeliveries(WebhookDeliveriesQueryData::fromArray([
        'event' => WebhookEvent::UploadCompleted,
        'status' => 'failed',
        'profile_username' => ' ',
        'limit' => '20',
        'include_payload' => true,
    ]));
    $client->getWebhookDelivery('d/1');
    $client->redeliverWebhook('d1');
    $client->generateJwt(new GenerateJwtData(username: 'profile', ui_labels: ['a', 'b']));
    $client->generateJwt(new GenerateJwtData(username: 'profile', ui_labels: []));

    $sent = fn (string $method, string $path, ?array $data = null): bool => $http->recorded(
        fn ($request): bool => $request->method() === $method
            && str_ends_with(strtok((string) $request->url(), '?'), $path)
            && ($data === null || $request->data() === $data)
    ) !== [];

    expect($sent('GET', '/uploadposts/me'))->toBeTrue()
        ->and($sent('GET', '/uploadposts/billing/auto-upgrade'))->toBeTrue()
        ->and($sent('PUT', '/uploadposts/billing/auto-upgrade', ['enabled' => false]))->toBeTrue()
        ->and($sent('POST', '/uploadposts/users/notifications/test'))->toBeTrue()
        ->and($sent('POST', '/uploadposts/users/webhook-secret'))->toBeTrue()
        ->and($sent('GET', '/uploadposts/users/profile-webhook', ['profile_username' => 'acme']))->toBeTrue()
        ->and($sent('POST', '/uploadposts/users/profile-webhook', ['profile_username' => 'acme', 'webhook_url' => 'https://acme.example.com/hook']))->toBeTrue()
        ->and($sent('POST', '/uploadposts/users/profile-webhook', ['profile_username' => 'acme', 'webhook_url' => 'https://acme.example.com/hook', 'webhook_events' => ['upload_completed' => true]]))->toBeTrue()
        ->and($sent('POST', '/uploadposts/users/profile-webhook', ['profile_username' => 'reset', 'webhook_url' => 'https://acme.example.com/hook', 'webhook_events' => null]))->toBeTrue()
        ->and($sent('DELETE', '/uploadposts/users/profile-webhook', ['profile_username' => 'acme']))->toBeTrue()
        ->and($sent('GET', '/uploadposts/webhooks/deliveries', ['event' => 'upload_completed', 'status' => 'failed', 'limit' => '20', 'include_payload' => 'true']))->toBeTrue()
        ->and($sent('GET', '/uploadposts/webhooks/deliveries/d%2F1'))->toBeTrue()
        ->and($sent('POST', '/uploadposts/webhooks/deliveries/d1/redeliver'))->toBeTrue()
        ->and($http->recorded(fn ($request): bool => str_contains($request->body(), '"ui_labels":{"0":"a","1":"b"}')))->not->toBeEmpty()
        ->and($http->recorded(fn ($request): bool => str_contains($request->body(), '"ui_labels":{}')))->not->toBeEmpty()
        ->and(fn (): Softgeng\UploadPost\Data\Responses\NotificationConfigResponse => $client->configureWebhook(' '))->toThrow(InvalidArgumentException::class, 'webhook_url is required.')
        ->and(fn (): Softgeng\UploadPost\Data\Responses\ProfileWebhookResponse => $client->configureProfileWebhook('acme', ' '))->toThrow(InvalidArgumentException::class, 'webhook_url is required.')
        ->and(fn (): Softgeng\UploadPost\Data\Responses\ProfileWebhookResponse => $client->getProfileWebhook(' '))->toThrow(InvalidArgumentException::class, 'profile_username is required.')
        ->and(fn (): Softgeng\UploadPost\Data\Responses\MessageResponse => $client->deleteProfileWebhook(' '))->toThrow(InvalidArgumentException::class, 'profile_username is required.')
        ->and(fn (): Softgeng\UploadPost\Data\Responses\WebhookDeliveryResponse => $client->getWebhookDelivery(' '))->toThrow(InvalidArgumentException::class, 'delivery_id is required.')
        ->and(fn (): Softgeng\UploadPost\Data\Responses\WebhookDeliveryResponse => $client->redeliverWebhook(' '))->toThrow(InvalidArgumentException::class, 'delivery_id is required.')
        ->and(fn (): WebhookDeliveriesQueryData => WebhookDeliveriesQueryData::fromArray(['status' => 'lost']))->toThrow(InvalidArgumentException::class, 'Invalid status.');
});

it('calls queue endpoints', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http);

    expect($client->getQueueSettings('profile')->queue_settings?->timezone)->toBe('America/New_York')
        ->and($client->updateQueueSettings(
            'profile',
            timezone: 'Europe/Madrid',
            slots: [['hour' => 8, 'minute' => 30]],
            days_of_week: [0, 1, 2, 3, 4],
            max_posts_per_slot: 2,
        )->success)->toBeTrue()
        ->and($client->updateQueueSettings(
            'profile',
            slots_mode: QueueSlotsMode::Auto,
            auto_slots_count: 3,
            auto_platforms: [Platform::Instagram, Platform::TikTok],
            refresh: false,
        )->success)->toBeTrue()
        ->and($client->getQueuePreview('profile', 5)->slots[0]->datetime_utc)->toBe('2026-01-01T14:00:00+00:00')
        ->and($client->getQueuePreview('profile', 5)->slots[0]->available)->toBeTrue()
        ->and($client->markQueueSlotFull('profile', '2026-01-01T14:00:00+00:00')->full_slots)->toBe(['2026-01-01T14:00:00+00:00'])
        ->and($client->unmarkQueueSlotFull('profile', '2026-01-01T14:00:00+00:00')->message)->toBe('done')
        ->and($client->getNextAvailableSlot('profile')->next_slot?->timezone)->toBe('America/New_York');

    $http->assertSent(
        fn ($request): bool => $request->method() === 'GET'
            && str_contains((string) $request->url(), '/uploadposts/queue/settings?profile_username=profile')
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST'
            && str_ends_with((string) $request->url(), '/uploadposts/queue/settings')
            && $request->data() === [
                'profile_username' => 'profile',
                'timezone' => 'Europe/Madrid',
                'slots' => [['hour' => 8, 'minute' => 30]],
                'days_of_week' => [0, 1, 2, 3, 4],
                'max_posts_per_slot' => 2,
            ]
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST'
            && str_ends_with((string) $request->url(), '/uploadposts/queue/settings')
            && $request->data() === [
                'profile_username' => 'profile',
                'slots_mode' => 'auto',
                'auto_slots_count' => 3,
                'auto_platforms' => ['instagram', 'tiktok'],
                'refresh' => false,
            ]
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'GET'
            && str_contains((string) $request->url(), '/uploadposts/queue/preview?profile_username=profile&count=5')
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST'
            && str_ends_with((string) $request->url(), '/uploadposts/queue/slot-full')
            && $request['profile_username'] === 'profile'
            && $request['slot_datetime'] === '2026-01-01T14:00:00+00:00'
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'DELETE'
            && str_ends_with((string) $request->url(), '/uploadposts/queue/slot-full')
            && $request['profile_username'] === 'profile'
            && $request['slot_datetime'] === '2026-01-01T14:00:00+00:00'
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'GET'
            && str_contains((string) $request->url(), '/uploadposts/queue/next-slot?profile_username=profile')
    );
});

it('edits, unpublishes, retries, reposts and acts on published posts', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http, [
        'success' => true, 'platform' => 'x', 'post_id' => '987', 'previous_post_id' => '123',
        'edit_history_post_ids' => ['123', '987'], 'url' => 'https://x.com/a/status/987', 'updated' => ['message'],
        'updated_fields' => ['license'], 'snippet' => ['title' => 'T'], 'status' => ['license' => 'creativeCommon'],
        'localizations' => ['es' => ['title' => 'T']], 'changes' => [], 'not_applied' => ['brand_partner' => 'UC1'],
        'warnings' => ['brand_partner was not kept'], 'deleted_id' => '555', 'cloned_from' => 'abc',
        'retried_platforms' => ['x'], 'skipped_platforms' => ['youtube'], 'parent_post_id' => 'urn:li:share:1',
        'author' => 'urn:li:person:2', 'reposted' => true, 'repost_id' => '42', 'action' => 'bookmark', 'bookmarked' => true,
    ]);

    $edit = $client->editPost(new EditPostData(
        platform: Platform::YouTube, user: 'profile', post_id: 'vid', title: 'New', description: ' ', tags: ['a'], license: YouTubeLicense::CreativeCommon,
        localizations: ['es' => ['title' => 'Nuevo']], localizations_remove: ['fr'],
    ));
    $unpublish = $client->unpublishPost(Platform::Threads, 'profile', '555');
    $retry = $client->retryPost(request_id: ' ', job_id: 'job', scheduled_date: '2026-03-01T10:00:00Z');
    $repost = $client->repost(Platform::LinkedIn, 'profile', 'urn:li:share:1', commentary: 'Worth it', target_linkedin_page_id: ' ');
    $action = $client->actOnPost(Platform::X, 'profile', '123', PostAction::Bookmark, folder_id: 'f1');

    $requests = $http->recorded()->map(fn (array $pair): array => [$pair[0]->method(), parse_url((string) $pair[0]->url(), PHP_URL_PATH), $pair[0]->data()])->all();
    expect($requests)->toBe([
        ['POST', '/api/uploadposts/posts/edit', ['platform' => 'youtube', 'user' => 'profile', 'post_id' => 'vid', 'title' => 'New', 'tags' => ['a'], 'license' => 'creativeCommon', 'localizations' => ['es' => ['title' => 'Nuevo']], 'localizations_remove' => ['fr']]],
        ['POST', '/api/uploadposts/posts/unpublish', ['platform' => 'threads', 'user' => 'profile', 'post_id' => '555']],
        ['POST', '/api/uploadposts/posts/retry', ['job_id' => 'job', 'scheduled_date' => '2026-03-01T10:00:00Z']],
        ['POST', '/api/uploadposts/posts/repost', ['platform' => 'linkedin', 'user' => 'profile', 'post_id' => 'urn:li:share:1', 'commentary' => 'Worth it']],
        ['POST', '/api/uploadposts/posts/action', ['user' => 'profile', 'platform' => 'x', 'action' => 'bookmark', 'post_id' => '123', 'folder_id' => 'f1']],
    ])
        ->and([$edit->post_id, $edit->previous_post_id, $edit->edit_history_post_ids, $edit->updated, $edit->updated_fields, $edit->snippet, $edit->status, $edit->localizations, $edit->not_applied, $edit->warnings])
        ->toBe(['987', '123', ['123', '987'], ['message'], ['license'], ['title' => 'T'], ['license' => 'creativeCommon'], ['es' => ['title' => 'T']], ['brand_partner' => 'UC1'], ['brand_partner was not kept']])
        ->and([$unpublish->success, $unpublish->platform, $unpublish->deleted_id])->toBe([true, 'x', '555'])
        ->and([$retry->request_id, $retry->job_id, $retry->cloned_from, $retry->retried_platforms, $retry->skipped_platforms])->toBe(['req_123', 'job_123', 'abc', ['x'], ['youtube']])
        ->and([$repost->post_id, $repost->url, $repost->parent_post_id, $repost->author, $repost->reposted, $repost->repost_id])->toBe(['987', 'https://x.com/a/status/987', 'urn:li:share:1', 'urn:li:person:2', true, '42'])
        ->and([$action->platform, $action->action, $action->post_id, $action->bookmarked])->toBe(['x', PostAction::Bookmark, '987', true])
        ->and(fn (): mixed => $client->unpublishPost(Platform::X, ' ', '1'))->toThrow(InvalidArgumentException::class, 'user is required.')
        ->and(fn (): mixed => $client->repost(Platform::X, 'profile', ' '))->toThrow(InvalidArgumentException::class, 'post_id is required.')
        ->and(fn (): mixed => $client->actOnPost(Platform::X, 'profile', ' ', PostAction::Unrepost))->toThrow(InvalidArgumentException::class, 'post_id is required.')
        ->and(fn (): mixed => $client->retryPost(job_id: 'job', scheduled_date: 'tomorrow'))->toThrow(InvalidArgumentException::class, 'scheduled_date must be a valid ISO 8601 date.');
});

it('builds edit requests the same way from arrays and rejects malformed fields', function (): void {
    $data = EditPostData::fromArray([
        'platform' => 'facebook', 'user' => 'profile', 'post_id' => '1', 'message' => 'Updated', 'is_pinned' => 'true',
        'linkedin_visibility' => '', 'scheduled_publish_time' => '1767225600',
    ]);

    expect($data->toArray())->toBe(['platform' => 'facebook', 'user' => 'profile', 'post_id' => '1', 'message' => 'Updated', 'is_pinned' => true, 'scheduled_publish_time' => '1767225600'])
        ->and(EditPostData::fromArray($data->toArray()))->toEqual($data)
        ->and(fn (): EditPostData => EditPostData::fromArray(['user' => 'profile', 'post_id' => '1']))->toThrow(InvalidArgumentException::class, 'platform is required.')
        ->and(fn (): EditPostData => new EditPostData(Platform::X, 'profile', ' '))->toThrow(InvalidArgumentException::class, 'post_id is required.')
        ->and(fn (): EditPostData => new EditPostData(Platform::YouTube, 'profile', '1', localizations: ['es' => ['title' => 1]]))->toThrow(InvalidArgumentException::class, 'localizations must map languages')
        ->and(fn (): EditPostData => EditPostData::fromArray(['platform' => 'youtube', 'user' => 'p', 'post_id' => '1', 'localizations' => 'es']))->toThrow(InvalidArgumentException::class, 'localizations must map languages')
        ->and(fn (): EditPostData => EditPostData::fromArray(['platform' => 'youtube', 'user' => 'p', 'post_id' => '1', 'video_id' => '1']))->toThrow(InvalidArgumentException::class, 'Unknown field video_id');
});

it('leaves blank lists and blank edit fields out of queue and schedule requests', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http);

    $client->updateQueueSettings('profile', slots: [], days_of_week: [], auto_platforms: []);
    $client->editScheduled('job_123', fields: ['title' => ' ', 'cover_url' => null, 'privacyStatus' => 'public']);

    $bodies = $http->recorded()->map(fn (array $pair): array => $pair[0]->data())->all();
    expect($bodies)->toBe([
        ['profile_username' => 'profile'],
        ['fields' => ['cover_url' => null, 'privacyStatus' => 'public']],
    ]);
});

it('validates queue request types before sending', function (): void {
    $client = uploadPostClientWithFake(new HttpFactory);

    expect(fn (): mixed => $client->markQueueSlotFull('profile', '01/01/2026 14:00'))
        ->toThrow(InvalidArgumentException::class, 'slot_datetime must be a valid ISO 8601 date.')
        ->and(fn (): mixed => $client->unmarkQueueSlotFull('profile', 'tomorrow'))
        ->toThrow(InvalidArgumentException::class, 'slot_datetime must be a valid ISO 8601 date.')
        ->and(fn (): ScheduledPostsQueryData => new ScheduledPostsQueryData(from: '12/01/2024'))
        ->toThrow(InvalidArgumentException::class, 'from must be a valid ISO 8601 date.')
        ->and(fn (): ScheduledPostsQueryData => ScheduledPostsQueryData::fromArray(['to' => 'next week']))
        ->toThrow(InvalidArgumentException::class, 'to must be a valid ISO 8601 date.')
        ->and(ScheduledPostsQueryData::fromArray(['from' => ' ', 'to' => '2026-02-01'])->toQuery())->toBe(['to' => '2026-02-01']);

    expect(fn (): mixed => $client->updateQueueSettings('profile', slots: [['hour' => '9', 'minute' => 0]]))
        ->toThrow(InvalidArgumentException::class, 'Each queue slot must contain an integer hour and minute.')
        ->and(fn (): mixed => $client->updateQueueSettings('profile', days_of_week: ['monday']))
        ->toThrow(InvalidArgumentException::class, 'days_of_week must be a list of integers.')
        ->and(fn (): mixed => $client->updateQueueSettings('profile', auto_platforms: ['instagram']))
        ->toThrow(InvalidArgumentException::class, 'auto_platforms must be a list of Platform values.')
        ->and(fn (): mixed => $client->getTotalImpressions('profile', metrics: ['likes']))
        ->toThrow(InvalidArgumentException::class, 'metrics must be a list of TotalImpressionsMetric values.')
        ->and(fn (): mixed => $client->getTotalImpressions('profile', date: '15/02/2026'))
        ->toThrow(InvalidArgumentException::class, 'date must be a YYYY-MM-DD date.');
});

it('validates scheduled edits and date filters before sending', function (): void {
    $client = uploadPostClientWithFake(new HttpFactory);

    expect(fn (): mixed => $client->editScheduled('job_123', title: 'Updated title'))
        ->not->toThrow(InvalidArgumentException::class)
        ->and(fn (): mixed => $client->editScheduled('job_123', 'not-a-date'))
        ->toThrow(InvalidArgumentException::class, 'scheduled_date must be a valid ISO 8601 date.')
        ->and(fn (): mixed => $client->getAudience(Platform::TikTok, 'profile', 'last week'))
        ->toThrow(InvalidArgumentException::class, 'start_date must be a YYYY-MM-DD date.')
        ->and(fn (): mixed => $client->getAudience(Platform::TikTok, 'profile', '2026-08-01T10:00:00Z'))
        ->toThrow(InvalidArgumentException::class, 'start_date must be a YYYY-MM-DD date.')
        ->and(fn (): mixed => $client->getAudience(Platform::TikTok, 'profile', end_date: 'yesterday'))
        ->toThrow(InvalidArgumentException::class, 'end_date must be a YYYY-MM-DD date.')
        ->and(fn (): mixed => $client->getCachedPostAnalytics('profile', since: 'last week'))
        ->toThrow(InvalidArgumentException::class, 'since must be a YYYY-MM-DD date.')
        ->and(fn (): mixed => $client->getCachedPostAnalytics('profile', until: '2026-07-28 '))
        ->toThrow(InvalidArgumentException::class, 'until must be a YYYY-MM-DD date.')
        ->and(fn (): mixed => $client->editScheduled('job_123', ' 2026-01-01T00:00:00Z'))
        ->toThrow(InvalidArgumentException::class, 'scheduled_date must be a valid ISO 8601 date.')
        ->and(fn (): mixed => $client->editScheduled('job_123', '2026-01-01T00:00:00Z', 'Africa/Lagos'))
        ->not->toThrow(InvalidArgumentException::class)
        ->and(fn (): mixed => $client->editScheduled('job_123', ' ', caption: 'New'))
        ->not->toThrow(InvalidArgumentException::class)
        ->and(fn (): mixed => $client->editScheduled('job_123', platform_content: ['telegram' => ['title' => 'x']]))
        ->toThrow(InvalidArgumentException::class, 'platform_content must map platform values to text fields.')
        ->and(fn (): mixed => $client->editScheduled('job_123', platform_content: ['youtube' => 'x']))
        ->toThrow(InvalidArgumentException::class, 'platform_content must map platform values to text fields.')
        ->and(fn (): mixed => $client->editScheduled('job_123', fields: ['tags']))
        ->toThrow(InvalidArgumentException::class, 'fields must be keyed by upload field name.');
});

it('reads a scheduled post and its thumbnail and edits its options', function (): void {
    $http = new HttpFactory;
    $http->fake([
        '*/schedule/job%201/thumbnail' => $http->response(['job_id' => 'job 1', 'retry_after' => 5], 202),
        '*/schedule/job%201' => $http->response([
            'success' => true, 'job_id' => 'job 1', 'post_type' => 'video', 'profile_username' => 'brand',
            'platforms' => ['tiktok', 'youtube'], 'scheduled_date' => '2025-10-05T10:30:00+00:00', 'original_timezone' => 'Europe/Madrid',
            'form' => ['title' => 'My video', 'is_aigc' => 'true'], 'media_urls' => ['https://cdn.example/video.mp4'],
            'thumbnail_url' => 'https://cdn.example/thumb.jpg', 'cover_preview_url' => null, 'kept_files' => ['thumbnail_gcs_path'],
            'editable' => false, 'not_editable_reason' => 'publishing',
        ]),
    ]);
    $client = new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $http);

    $post = $client->getScheduled('job 1');
    $thumbnail = $client->getScheduledThumbnail('job 1');
    $client->editScheduled('job 1', title: ' ', platform_content: ['youtube' => ['title' => 'YT']], fields: ['tags' => null, 'is_aigc' => false], cover_image_base64: 'data:image/png;base64,AAA', remove_cover: false);

    expect([$post->success, $post->job_id, $post->post_type, $post->profile_username, $post->platforms, $post->scheduled_date, $post->original_timezone])
        ->toBe([true, 'job 1', ScheduledPostType::Video, 'brand', ['tiktok', 'youtube'], '2025-10-05T10:30:00+00:00', 'Europe/Madrid'])
        ->and([$post->form, $post->media_urls, $post->thumbnail_url, $post->cover_preview_url, $post->kept_files, $post->editable, $post->not_editable_reason])
        ->toBe([['title' => 'My video', 'is_aigc' => 'true'], ['https://cdn.example/video.mp4'], 'https://cdn.example/thumb.jpg', null, ['thumbnail_gcs_path'], false, 'publishing'])
        ->and([$thumbnail->job_id, $thumbnail->thumbnail_url, $thumbnail->retry_after])->toBe(['job 1', null, 5])
        ->and(fn (): mixed => $client->getScheduled(' '))->toThrow(InvalidArgumentException::class, 'job_id is required.')
        ->and(fn (): mixed => $client->getScheduledThumbnail(''))->toThrow(InvalidArgumentException::class, 'job_id is required.');

    $http->assertSent(fn ($request): bool => $request->method() === 'PATCH'
        && $request->body() === '{"platform_content":{"youtube":{"title":"YT"}},"fields":{"tags":null,"is_aigc":false},"cover_image_base64":"data:image\/png;base64,AAA","remove_cover":false}');
});

it('validates platform resource identifiers before sending', function (): void {
    $client = uploadPostClientWithFake(new HttpFactory);

    expect(fn (): mixed => $client->selectFacebookPage('', 'profile'))
        ->toThrow(InvalidArgumentException::class, 'facebook_page_id and profile_username are required.')
        ->and(fn (): mixed => $client->selectLinkedInPage('', 'profile'))
        ->toThrow(InvalidArgumentException::class, 'linkedin_page_id and profile_username are required.');
});

it('calls platform-aware comment and platform resource endpoints', function (): void {
    $http = new HttpFactory;
    $client = uploadPostClientWithFake($http, [
        'id' => 'comment_456',
        'platform' => 'tiktok',
        'action' => 'hide',
        'comment_id' => 'comment_123',
        'deleted_id' => 'comment_123',
        'result' => ['comment_id' => 'comment_456'],
    ]);

    expect($client->getPostComments(new CommentQueryData(
        platform: Platform::TikTok,
        user: 'profile',
        post_id: 'post_123',
        limit: 20,
        comment_id: 'parent_123',
    ))->comments[0]->id)->toBe('1')
        ->and($client->createComment(new CreateCommentData(
            platform: Platform::TikTok,
            user: 'profile',
            message: 'Thanks',
            comment_id: 'comment_123',
            post_id: 'post_123',
        ))->result?->comment_id)->toBe('comment_456')
        ->and($client->createComment(new CreateCommentData(
            platform: Platform::TikTok,
            user: 'profile',
            post_id: 'post_123',
            image: __FILE__,
        )))->toBeInstanceOf(CreateCommentResponse::class)
        ->and($client->deleteComment(new DeleteCommentData(
            platform: Platform::LinkedIn,
            user: 'profile',
            comment_id: 'comment_123',
            post_id: 'urn:li:ugcPost:123',
        ))->deleted_id)->toBe('comment_123')
        ->and($client->actOnComment(new CommentActionData(
            platform: Platform::TikTok,
            user: 'profile',
            action: CommentAction::Hide,
            comment_id: 'comment_123',
            post_id: 'post_123',
        ))->action)->toBe(CommentAction::Hide)
        ->and($client->getFacebookPages('profile')->pages[0]->name)->toBe('My Business Page')
        ->and($client->getFacebookPage('profile')->selected_page_id)->toBe('109876543210987')
        ->and($client->selectFacebookPage('109876543210987', 'profile')->facebook_page_id)->toBe('109876543210987')
        ->and($client->clearFacebookPage('profile')->get('status'))->toBe('ok')
        ->and($client->getLinkedInPages('profile')->pages[0]->account_id)->toBe('1234567890123456')
        ->and($client->getLinkedInPage('profile')->selected_page_name)->toBe('My Business Page')
        ->and($client->selectLinkedInPage('1234567890123456', 'profile')->linkedin_page_id)->toBe('1234567890123456')
        ->and($client->clearLinkedInPage('profile')->get('status'))->toBe('ok');

    $http->assertSent(
        fn ($request): bool => $request->method() === 'GET'
            && str_contains((string) $request->url(), '/uploadposts/comments?platform=tiktok&user=profile&post_id=post_123&limit=20&comment_id=parent_123')
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST'
            && str_ends_with((string) $request->url(), '/uploadposts/comments/create')
            && ! $request->isMultipart()
            && $request['platform'] === 'tiktok'
            && $request['post_id'] === 'post_123'
            && $request['comment_id'] === 'comment_123'
    );
    $http->assertSent(
        fn ($request): bool => $request->isMultipart()
            && str_ends_with((string) $request->url(), '/uploadposts/comments/create')
            && str_contains($request->body(), 'name="post_id"')
            && str_contains($request->body(), 'name="image"; filename="UploadPostClientEndpointTest.php"')
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'DELETE'
            && str_ends_with((string) $request->url(), '/uploadposts/comments/delete')
            && $request['platform'] === 'linkedin'
            && $request['post_id'] === 'urn:li:ugcPost:123'
    );
    $http->assertSent(
        fn ($request): bool => $request->method() === 'POST'
            && str_ends_with((string) $request->url(), '/uploadposts/comments/action')
            && $request['platform'] === 'tiktok'
            && $request['action'] === 'hide'
            && $request['post_id'] === 'post_123'
    );
});
