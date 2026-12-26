<?php

declare(strict_types=1);

namespace Softgeng\UploadPost;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use InvalidArgumentException;
use Softgeng\UploadPost\Data\AnalyticsQueryData;
use Softgeng\UploadPost\Data\CommentActionData;
use Softgeng\UploadPost\Data\CommentQueryData;
use Softgeng\UploadPost\Data\CreateCommentData;
use Softgeng\UploadPost\Data\DeleteCommentData;
use Softgeng\UploadPost\Data\GenerateJwtData;
use Softgeng\UploadPost\Data\HistoryQueryData;
use Softgeng\UploadPost\Data\NotificationConfigData;
use Softgeng\UploadPost\Data\Responses\AnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\AudienceResponse;
use Softgeng\UploadPost\Data\Responses\CachedPostAnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\CancelScheduledPostResponse;
use Softgeng\UploadPost\Data\Responses\CommentActionResponse;
use Softgeng\UploadPost\Data\Responses\CommentsResponse;
use Softgeng\UploadPost\Data\Responses\CreateCommentResponse;
use Softgeng\UploadPost\Data\Responses\CreateUserResponse;
use Softgeng\UploadPost\Data\Responses\DeleteCommentResponse;
use Softgeng\UploadPost\Data\Responses\FacebookPagePinResponse;
use Softgeng\UploadPost\Data\Responses\FacebookPageSelectionResponse;
use Softgeng\UploadPost\Data\Responses\FacebookPagesResponse;
use Softgeng\UploadPost\Data\Responses\HistoryResponse;
use Softgeng\UploadPost\Data\Responses\InstagramPublishingLimitResponse;
use Softgeng\UploadPost\Data\Responses\JwtResponse;
use Softgeng\UploadPost\Data\Responses\LinkedInPagePinResponse;
use Softgeng\UploadPost\Data\Responses\LinkedInPageSelectionResponse;
use Softgeng\UploadPost\Data\Responses\LinkedInPagesResponse;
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
use Softgeng\UploadPost\Data\Responses\ValidateJwtResponse;
use Softgeng\UploadPost\Data\Responses\YouTubeThumbnailResponse;
use Softgeng\UploadPost\Data\ScheduledPostsQueryData;
use Softgeng\UploadPost\Data\UploadDocumentData;
use Softgeng\UploadPost\Data\UploadPhotosData;
use Softgeng\UploadPost\Data\UploadTextData;
use Softgeng\UploadPost\Data\UploadVideoData;
use Softgeng\UploadPost\Enums\BenchmarkCategory;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\TikTokMusicDateRange;
use Softgeng\UploadPost\Enums\WeekStartDay;
use Softgeng\UploadPost\Exceptions\UploadPostConnectionException;
use Softgeng\UploadPost\Exceptions\UploadPostException;
use Softgeng\UploadPost\Exceptions\UploadPostValidationException;
use Softgeng\UploadPost\Support\Iso8601;
use Softgeng\UploadPost\Support\Media;
use Softgeng\UploadPost\Support\MultipartPayload;
use Softgeng\UploadPost\Support\UploadPostConfig;
use Softgeng\UploadPost\Testing\UploadPostFake;
use Throwable;

final readonly class UploadPostClient
{
    private HttpFactory $httpFactory;

    public function __construct(
        private UploadPostConfig $config,
        ?HttpFactory $httpFactory = null,
    ) {
        $this->httpFactory = $httpFactory ?? new HttpFactory;
    }

    public static function make(
        string $api_key,
        ?UploadPostConfig $config = null,
        ?HttpFactory $httpFactory = null
    ): self {
        if (! $config instanceof UploadPostConfig) {
            return new self(new UploadPostConfig(apiKey: $api_key), $httpFactory);
        }

        return new self(new UploadPostConfig(
            apiKey: $api_key,
            baseUrl: $config->baseUrl,
            timeout: $config->timeout,
            connectTimeout: $config->connectTimeout,
            retryTimes: $config->retryTimes,
            retrySleepMs: $config->retrySleepMs,
            throwOnValidation: $config->throwOnValidation,
        ), $httpFactory);
    }

    /**
     * @param  array<string, mixed>|callable  $responses
     */
    public static function fake(
        array|callable $responses = [],
        ?UploadPostConfig $config = null
    ): UploadPostFake {
        return UploadPostFake::make($responses, $config);
    }

    public function uploadVideo(UploadVideoData $data): UploadResponse
    {
        return UploadResponse::fromArray(
            $this->multipart('/upload', $data->toMultipart()->all(), $this->idempotencyHeaders($data->idempotency_key))
        );
    }

    public function uploadPhotos(UploadPhotosData $data): UploadResponse
    {
        return UploadResponse::fromArray(
            $this->multipart('/upload_photos', $data->toMultipart()->all(), $this->idempotencyHeaders($data->idempotency_key))
        );
    }

    public function uploadText(UploadTextData $data): UploadResponse
    {
        return UploadResponse::fromArray(
            $this->multipart('/upload_text', $data->toMultipart()->all(), $this->idempotencyHeaders($data->idempotency_key))
        );
    }

    public function uploadDocument(UploadDocumentData $data): UploadResponse
    {
        return UploadResponse::fromArray(
            $this->multipart('/upload_document', $data->toMultipart()->all())
        );
    }

    public function getStatus(string $request_id): StatusResponse
    {
        $this->requireNonBlank($request_id, 'request_id');

        return StatusResponse::fromArray($this->get('/uploadposts/status', ['request_id' => $request_id]));
    }

    public function getJobStatus(string $job_id): StatusResponse
    {
        $this->requireNonBlank($job_id, 'job_id');

        return StatusResponse::fromArray($this->get('/uploadposts/status', ['job_id' => $job_id]));
    }

    public function getHistory(int|HistoryQueryData $page = 1, int $limit = 10): HistoryResponse
    {
        $query = $page instanceof HistoryQueryData
            ? $page
            : new HistoryQueryData(page: $page, limit: $limit);

        return HistoryResponse::fromArray(
            $this->get('/uploadposts/history', $query->toQuery())
        );
    }

    public function getAnalytics(string $profileUsername, ?AnalyticsQueryData $query = null): AnalyticsResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');

        $queryParameters = $query?->toQuery() ?? [];

        if (! isset($queryParameters['platforms'])) {
            throw new InvalidArgumentException('At least one analytics platform is required.');
        }

        return AnalyticsResponse::fromArray(
            $this->get('/analytics/'.rawurlencode($profileUsername), $queryParameters)
        );
    }

    /**
     * @param  array<string,mixed>  $query
     */
    public function getTotalImpressions(string $profileUsername, array $query = []): TotalImpressionsResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');

        return TotalImpressionsResponse::fromArray(
            $this->get('/uploadposts/total-impressions/'.rawurlencode($profileUsername), $query)
        );
    }

    public function getPostAnalytics(string $request_id, ?Platform $platform = null): PostAnalyticsResponse
    {
        $this->requireNonBlank($request_id, 'request_id');

        return PostAnalyticsResponse::fromArray(
            $this->get(
                '/uploadposts/post-analytics/'.rawurlencode($request_id),
                $this->clean(['platform' => $platform?->value]),
            )
        );
    }

    public function getPostAnalyticsByPlatformId(
        string $platform_post_id,
        Platform $platform,
        string $user
    ): PostAnalyticsResponse {
        $this->requireNonBlank($platform_post_id, 'platform_post_id');
        $this->requireNonBlank($user, 'user');

        return PostAnalyticsResponse::fromArray(
            $this->get(
                '/uploadposts/post-analytics',
                ['platform_post_id' => $platform_post_id, 'platform' => $platform->value, 'user' => $user]
            )
        );
    }

    public function getCachedPostAnalytics(
        string $user,
        ?Platform $platform = null,
        ?int $limit = null,
        ?string $cursor = null,
        ?string $since = null,
        ?string $until = null,
    ): CachedPostAnalyticsResponse {
        $this->requireNonBlank($user, 'user');
        $since = $this->optionalDay($since, 'since');
        $until = $this->optionalDay($until, 'until');

        return CachedPostAnalyticsResponse::fromArray(
            $this->get('/uploadposts/post-analytics/cached', $this->clean([
                'user' => $user,
                'platform' => $platform?->value,
                'limit' => $limit,
                'cursor' => $cursor,
                'since' => $since,
                'until' => $until,
            ]))
        );
    }

    public function getPlatformMetrics(): PlatformMetricsResponse
    {
        return PlatformMetricsResponse::fromArray($this->get('/uploadposts/platform-metrics'));
    }

    /**
     * @param  array<string,string>  $query
     */
    public function getMedia(Platform $platform, string $user, array $query = []): MediaResponse
    {
        $this->requireNonBlank($user, 'user');

        return MediaResponse::fromArray(
            $this->get('/uploadposts/media', [...$query, 'platform' => $platform->value, 'user' => $user])
        );
    }

    public function getTikTokTrendingMusic(
        string $user,
        ?string $genre = null,
        ?string $countryCode = null,
        ?TikTokMusicDateRange $dateRange = null,
    ): TikTokTrendingMusicResponse {
        $this->requireNonBlank($user, 'user');

        return TikTokTrendingMusicResponse::fromArray($this->get('/uploadposts/tiktok/music/trending', $this->clean([
            'user' => $user,
            'genre' => $genre,
            'country_code' => $countryCode,
            'date_range' => $dateRange?->value,
        ])));
    }

    public function searchTikTokMusic(
        string $user,
        ?string $q = null,
        ?string $genre = null,
        ?string $countryCode = null,
        ?TikTokMusicDateRange $dateRange = null,
        ?int $limit = null,
    ): TikTokMusicSearchResponse {
        $this->requireNonBlank($user, 'user');

        return TikTokMusicSearchResponse::fromArray($this->get('/uploadposts/tiktok/music/search', $this->clean([
            'user' => $user,
            'q' => $q,
            'genre' => $genre,
            'country_code' => $countryCode,
            'date_range' => $dateRange?->value,
            'limit' => $limit,
        ])));
    }

    public function getTikTokLocations(string $user, string $q): TikTokLocationsResponse
    {
        $this->requireNonBlank($user, 'user');
        $this->requireNonBlank($q, 'q');

        return TikTokLocationsResponse::fromArray($this->get('/uploadposts/tiktok/locations', [
            'user' => $user,
            'q' => $q,
        ]));
    }

    public function getTikTokPublishingSettings(string $user): TikTokPublishingSettingsResponse
    {
        $this->requireNonBlank($user, 'user');

        return TikTokPublishingSettingsResponse::fromArray(
            $this->get('/uploadposts/tiktok/settings', ['user' => $user])
        );
    }

    public function getInstagramPublishingLimit(string $user, ?bool $refresh = null): InstagramPublishingLimitResponse
    {
        $this->requireNonBlank($user, 'user');

        return InstagramPublishingLimitResponse::fromArray(
            $this->get('/uploadposts/instagram/publishing_limit', $this->clean([
                'user' => $user,
                'refresh' => $refresh,
            ]))
        );
    }

    public function getThreadsPublishingLimit(string $user, ?bool $refresh = null): ThreadsPublishingLimitResponse
    {
        $this->requireNonBlank($user, 'user');

        return ThreadsPublishingLimitResponse::fromArray(
            $this->get('/uploadposts/threads/publishing_limit', $this->clean([
                'user' => $user,
                'refresh' => $refresh,
            ]))
        );
    }

    public function getAudience(
        string $user,
        ?string $startDate = null,
        ?string $endDate = null,
        ?BenchmarkCategory $benchmarkCategory = null,
        Platform $platform = Platform::TikTok,
    ): AudienceResponse {
        $this->requireNonBlank($user, 'user');
        $startDate = $this->optionalDay($startDate, 'start_date');
        $endDate = $this->optionalDay($endDate, 'end_date');

        return AudienceResponse::fromArray(
            $this->get('/uploadposts/audience', $this->clean([
                'platform' => $platform->value,
                'user' => $user,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'benchmark_category' => $benchmarkCategory?->value,
            ]))
        );
    }

    public function listScheduled(?ScheduledPostsQueryData $query = null): ScheduledPostsResponse
    {
        return ScheduledPostsResponse::fromArray(
            $this->get('/uploadposts/schedule', $query?->toQuery() ?? [])
        );
    }

    public function cancelScheduled(string $job_id): CancelScheduledPostResponse
    {
        $this->requireNonBlank($job_id, 'job_id');

        return CancelScheduledPostResponse::fromArray($this->delete('/uploadposts/schedule/'.rawurlencode($job_id)));
    }

    public function editScheduled(
        string $job_id,
        ?string $scheduled_date = null,
        ?string $timezone = null,
        ?string $title = null,
        ?string $caption = null,
    ): ScheduledPostResponse {
        $this->requireNonBlank($job_id, 'job_id');

        if ($scheduled_date === null && $timezone === null && $title === null && $caption === null) {
            throw new InvalidArgumentException('At least one scheduled post field is required.');
        }

        $this->validateIsoDate($scheduled_date, 'scheduled_date');

        return ScheduledPostResponse::fromArray(
            $this->patch(
                '/uploadposts/schedule/'.rawurlencode($job_id),
                $this->clean([
                    'scheduled_date' => $scheduled_date,
                    'timezone' => $timezone,
                    'title' => $title,
                    'caption' => $caption,
                ])
            )
        );
    }

    public function getQueueSettings(string $profileUsername): QueueSettingsResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');

        return QueueSettingsResponse::fromArray(
            $this->get('/uploadposts/queue/settings', ['profile_username' => $profileUsername])
        );
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    public function updateQueueSettings(string $profileUsername, array $settings = []): QueueSettingsResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');
        $this->validateQueueSettings($settings);

        return QueueSettingsResponse::fromArray(
            $this->post(
                '/uploadposts/queue/settings',
                $this->clean([...$settings, 'profile_username' => $profileUsername])
            )
        );
    }

    public function getQueuePreview(string $profileUsername, ?int $count = null): QueuePreviewResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');

        return QueuePreviewResponse::fromArray(
            $this->get(
                '/uploadposts/queue/preview',
                $this->clean(['profile_username' => $profileUsername, 'count' => $count])
            )
        );
    }

    public function markQueueSlotFull(string $profileUsername, string $slotDatetime): QueueSlotFullResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');
        $this->requireNonBlank($slotDatetime, 'slotDatetime');

        return QueueSlotFullResponse::fromArray(
            $this->post('/uploadposts/queue/slot-full', [
                'profile_username' => $profileUsername,
                'slot_datetime' => $slotDatetime,
            ])
        );
    }

    public function unmarkQueueSlotFull(string $profileUsername, string $slotDatetime): QueueSlotFullResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');
        $this->requireNonBlank($slotDatetime, 'slotDatetime');

        return QueueSlotFullResponse::fromArray(
            $this->delete('/uploadposts/queue/slot-full', [
                'profile_username' => $profileUsername,
                'slot_datetime' => $slotDatetime,
            ])
        );
    }

    public function getNextAvailableSlot(string $profileUsername): QueueNextSlotResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');

        return QueueNextSlotResponse::fromArray(
            $this->get('/uploadposts/queue/next-slot', ['profile_username' => $profileUsername])
        );
    }

    public function listUsers(): UserProfilesResponse
    {
        return UserProfilesResponse::fromArray($this->get('/uploadposts/users'));
    }

    public function getUser(string $username): UserResponse
    {
        $this->requireNonBlank($username, 'username');

        return UserResponse::fromArray($this->get('/uploadposts/users/'.rawurlencode($username)));
    }

    /**
     * @param  string|null  $display_name  Dashboard label; blank is omitted
     */
    public function createUser(string $username, ?string $display_name = null): CreateUserResponse
    {
        $this->requireNonBlank($username, 'username');

        return CreateUserResponse::fromArray($this->post('/uploadposts/users', $this->clean([
            'username' => $username,
            'display_name' => $display_name !== null && trim($display_name) !== '' ? $display_name : null,
        ])));
    }

    public function deleteUser(string $username): MessageResponse
    {
        $this->requireNonBlank($username, 'username');

        return MessageResponse::fromArray($this->delete('/uploadposts/users', ['username' => $username]));
    }

    public function generateJwt(GenerateJwtData $data): JwtResponse
    {
        return JwtResponse::fromArray($this->post('/uploadposts/users/generate-jwt', $data->toArray()));
    }

    public function validateJwt(string $jwt): ValidateJwtResponse
    {
        $this->requireNonBlank($jwt, 'jwt');

        return ValidateJwtResponse::fromArray(
            $this->send(
                fn () => $this->http('Bearer '.$jwt, withRetry: true)->get('/uploadposts/users/validate-jwt')
            )
        );
    }

    public function getUserPreferences(): UserPreferencesResponse
    {
        return UserPreferencesResponse::fromArray($this->get('/uploadposts/users/preferences'));
    }

    public function updateUserPreferences(WeekStartDay $weekStartDay): UserPreferencesResponse
    {
        return UserPreferencesResponse::fromArray(
            $this->post('/uploadposts/users/preferences', ['weekStartDay' => $weekStartDay->value])
        );
    }

    public function getNotificationConfig(): NotificationConfigResponse
    {
        return NotificationConfigResponse::fromArray($this->get('/uploadposts/users/notifications'));
    }

    public function deleteNotificationConfig(): NotificationConfigResponse
    {
        return NotificationConfigResponse::fromArray($this->delete('/uploadposts/users/notifications'));
    }

    public function configureNotifications(NotificationConfigData $data): NotificationConfigResponse
    {
        return NotificationConfigResponse::fromArray(
            $this->post('/uploadposts/users/notifications', $data->toArray())
        );
    }

    /**
     * @param  array<int|string, mixed>  $webhook_events
     */
    public function configureWebhook(
        string $webhook_url,
        array $webhook_events = []
    ): NotificationConfigResponse {
        return $this->configureNotifications(NotificationConfigData::webhook($webhook_url, $webhook_events));
    }

    public function getPostComments(CommentQueryData $data): CommentsResponse
    {
        return CommentsResponse::fromArray($this->get('/uploadposts/comments', $data->toQuery()));
    }

    public function createComment(CreateCommentData $data): CreateCommentResponse
    {
        if ($data->image === null) {
            return CreateCommentResponse::fromArray($this->post('/uploadposts/comments/create', $data->toArray()));
        }

        $image = Media::from($data->image);
        $image->validate('image');
        $payload = new MultipartPayload;
        foreach ($data->toArray() as $name => $value) {
            $payload->field($name, $value);
        }

        return CreateCommentResponse::fromArray($this->multipart('/uploadposts/comments/create', $payload->media('image', $image)->all()));
    }

    public function deleteComment(DeleteCommentData $data): DeleteCommentResponse
    {
        return DeleteCommentResponse::fromArray($this->delete('/uploadposts/comments/delete', $data->toArray()));
    }

    public function actOnComment(CommentActionData $data): CommentActionResponse
    {
        return CommentActionResponse::fromArray($this->post('/uploadposts/comments/action', $data->toArray()));
    }

    public function getFacebookPages(?string $profile = null): FacebookPagesResponse
    {
        return FacebookPagesResponse::fromArray(
            $this->get('/uploadposts/facebook/pages', $this->clean(['profile' => $profile]))
        );
    }

    public function getFacebookPage(string $profileUsername): FacebookPageSelectionResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');

        return FacebookPageSelectionResponse::fromArray(
            $this->get('/uploadposts/users/facebook-page', $this->clean(['profile_username' => $profileUsername]))
        );
    }

    public function selectFacebookPage(string $pageId, string $profileUsername): FacebookPagePinResponse
    {
        if (trim($pageId) === '' || trim($profileUsername) === '') {
            throw new InvalidArgumentException('pageId and profileUsername are required.');
        }

        return FacebookPagePinResponse::fromArray(
            $this->post('/uploadposts/users/facebook-page', $this->clean([
                'profile_username' => $profileUsername,
                'facebook_page_id' => $pageId,
            ]))
        );
    }

    public function clearFacebookPage(string $profileUsername): MessageResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');

        return MessageResponse::fromArray(
            $this->delete('/uploadposts/users/facebook-page', $this->clean(['profile_username' => $profileUsername]))
        );
    }

    public function getLinkedInPages(?string $profile = null): LinkedInPagesResponse
    {
        return LinkedInPagesResponse::fromArray(
            $this->get('/uploadposts/linkedin/pages', $this->clean(['profile' => $profile]))
        );
    }

    public function getLinkedInPage(string $profileUsername): LinkedInPageSelectionResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');

        return LinkedInPageSelectionResponse::fromArray(
            $this->get('/uploadposts/users/linkedin-page', $this->clean(['profile_username' => $profileUsername]))
        );
    }

    public function selectLinkedInPage(string $pageId, string $profileUsername): LinkedInPagePinResponse
    {
        if (trim($pageId) === '' || trim($profileUsername) === '') {
            throw new InvalidArgumentException('pageId and profileUsername are required.');
        }

        return LinkedInPagePinResponse::fromArray(
            $this->post('/uploadposts/users/linkedin-page', $this->clean([
                'profile_username' => $profileUsername,
                'linkedin_page_id' => $pageId,
            ]))
        );
    }

    public function clearLinkedInPage(string $profileUsername): MessageResponse
    {
        $this->requireNonBlank($profileUsername, 'profileUsername');

        return MessageResponse::fromArray(
            $this->delete('/uploadposts/users/linkedin-page', $this->clean(['profile_username' => $profileUsername]))
        );
    }

    public function setYouTubeThumbnail(
        string $user,
        string $videoId,
        string|object|null $thumbnail = null,
        ?string $thumbnailUrl = null,
    ): YouTubeThumbnailResponse {
        $this->requireNonBlank($user, 'user');
        $this->requireNonBlank($videoId, 'videoId');

        if (($thumbnail === null) === ($thumbnailUrl === null || trim($thumbnailUrl) === '')) {
            throw new InvalidArgumentException('Exactly one of thumbnail or thumbnailUrl is required.');
        }

        if (is_string($thumbnail) && preg_match('/^https?:\/\//i', trim($thumbnail)) === 1) {
            throw new InvalidArgumentException('thumbnail must be a local file input; use thumbnailUrl for URLs.');
        }

        if ($thumbnail !== null) {
            $media = Media::from($thumbnail);
            $media->validate('thumbnail');

            $payload = new MultipartPayload;
            $payload->field('user', $user)->field('video_id', $videoId)->media('thumbnail', $media);

            return YouTubeThumbnailResponse::fromArray(
                $this->multipart('/uploadposts/youtube/thumbnail', $payload->all())
            );
        }

        return YouTubeThumbnailResponse::fromArray($this->post('/uploadposts/youtube/thumbnail', [
            'user' => $user,
            'video_id' => $videoId,
            'thumbnail_url' => $thumbnailUrl,
        ]));
    }

    /**
     * Build a request with retries opt-in. Mutating calls must not be replayed
     * unless the endpoint provides an idempotency guarantee.
     */
    private function http(?string $authorization = null, bool $withRetry = false): PendingRequest
    {
        $request = $this->httpFactory
            ->baseUrl($this->config->baseUrl)
            ->acceptJson()
            ->timeout($this->config->timeout)
            ->connectTimeout($this->config->connectTimeout);

        if ($withRetry) {
            $request = $request->retry($this->config->retryTimes, $this->config->retrySleepMs, throw: false);
        }

        return $request->withHeaders([
            'Authorization' => $authorization ?? 'Apikey '.$this->config->apiKey,
        ]);
    }

    /**
     * @param  list<array{
     *  name:string,
     *  contents:mixed,
     *  filename?:string,
     *  headers?:array<string, string>
     * }> $parts
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    private function multipart(string $endpoint, array $parts, array $headers = []): array
    {
        return $this->send(
            fn () => $this->http(withRetry: isset($headers['X-Idempotency-Key']))
                ->withHeaders($headers)
                // Uploads are retried only when an idempotency key is present.
                // A connection failure after the server accepted a POST must not
                // create a second post.
                ->send('POST', $endpoint, ['multipart' => $parts])
        );
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function get(string $endpoint, array $query = []): array
    {
        return $this->send(fn () => $this->http(withRetry: true)->get($endpoint, $query));
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    private function post(string $endpoint, array $body = []): array
    {
        // JSON mutations have no documented idempotency guarantee, so never
        // replay them automatically after an ambiguous response.
        return $this->send(fn () => $this->http(withRetry: false)->asJson()->post($endpoint, $body));
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    private function patch(string $endpoint, array $body = []): array
    {
        return $this->send(fn () => $this->http(withRetry: false)->asJson()->patch($endpoint, $body));
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    private function delete(string $endpoint, array $body = []): array
    {
        return $this->send(fn () => $this->http(withRetry: false)->asJson()->delete($endpoint, $body));
    }

    /** @return array<string, mixed> */
    private function send(callable $request): array
    {
        try {
            /** @var Response $response */
            $response = $request();
        } catch (ConnectionException $e) {
            throw new UploadPostConnectionException(
                'Could not connect to Upload-Post API: '.$e->getMessage(),
                previous: $e
            );
        } catch (Throwable $e) {
            throw new UploadPostConnectionException(
                'Upload-Post request failed: '.$e->getMessage(),
                previous: $e
            );
        }

        if ($response->failed()) {
            if ($response->status() === 422 && $this->config->throwOnValidation) {
                throw UploadPostValidationException::fromResponse($response);
            }

            throw UploadPostException::fromResponse($response);
        }

        $json = $response->json();

        if (! is_array($json) && $response->body() !== '') {
            throw UploadPostException::fromResponse($response);
        }

        return $json ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function clean(array $data): array
    {
        return array_filter($data, static fn (mixed $value): bool => $value !== null && $value !== '');
    }

    private function requireNonBlank(string $value, string $field): void
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException("{$field} is required.");
        }
    }

    private function validateIsoDate(?string $value, string $field): void
    {
        if ($value !== null && ! Iso8601::isDate($value)) {
            throw new InvalidArgumentException("{$field} must be a valid ISO 8601 date.");
        }
    }

    /** Optional date filters: a blank value is left out so Upload-Post applies its default. */
    private function optionalDay(?string $value, string $field): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        if (! Iso8601::isDay($value)) {
            throw new InvalidArgumentException("{$field} must be a YYYY-MM-DD date.");
        }

        return $value;
    }

    /** @param array<string, mixed> $settings */
    private function validateQueueSettings(array $settings): void
    {
        if (array_key_exists('timezone', $settings) && ! is_string($settings['timezone'])) {
            throw new InvalidArgumentException('timezone must be a string.');
        }

        if (array_key_exists('slots', $settings)) {
            if (! is_array($settings['slots'])) {
                throw new InvalidArgumentException('slots must be an array.');
            }

            foreach ($settings['slots'] as $slot) {
                if (! is_array($slot) || ! is_int($slot['hour'] ?? null) || ! is_int($slot['minute'] ?? null)) {
                    throw new InvalidArgumentException('Each queue slot must contain an integer hour and minute.');
                }
            }
        }

        if (array_key_exists('days_of_week', $settings)
            && (! is_array($settings['days_of_week']) || array_filter($settings['days_of_week'], static fn (mixed $day): bool => ! is_int($day)) !== [])) {
            throw new InvalidArgumentException('days_of_week must be a list of integers.');
        }

        if (array_key_exists('max_posts_per_slot', $settings) && ! is_int($settings['max_posts_per_slot'])) {
            throw new InvalidArgumentException('max_posts_per_slot must be an integer.');
        }
    }

    /**
     * @return array<string, string>
     */
    private function idempotencyHeaders(?string $idempotencyKey): array
    {
        if ($idempotencyKey === null || trim($idempotencyKey) === '') {
            return [];
        }

        return ['X-Idempotency-Key' => $idempotencyKey];
    }
}
