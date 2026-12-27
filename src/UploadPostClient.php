<?php

declare(strict_types=1);

namespace Softgeng\UploadPost;

use BackedEnum;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use InvalidArgumentException;
use Softgeng\UploadPost\Data\AnalyticsQueryData;
use Softgeng\UploadPost\Data\CommentActionData;
use Softgeng\UploadPost\Data\CommentQueryData;
use Softgeng\UploadPost\Data\CreateCommentData;
use Softgeng\UploadPost\Data\DeleteCommentData;
use Softgeng\UploadPost\Data\EditPostData;
use Softgeng\UploadPost\Data\GenerateJwtData;
use Softgeng\UploadPost\Data\HistoryQueryData;
use Softgeng\UploadPost\Data\NotificationConfigData;
use Softgeng\UploadPost\Data\Responses\AnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\AudienceResponse;
use Softgeng\UploadPost\Data\Responses\AutoUpgradeResponse;
use Softgeng\UploadPost\Data\Responses\CachedPostAnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\CancelScheduledPostResponse;
use Softgeng\UploadPost\Data\Responses\CommentActionResponse;
use Softgeng\UploadPost\Data\Responses\CommentsResponse;
use Softgeng\UploadPost\Data\Responses\CreateCommentResponse;
use Softgeng\UploadPost\Data\Responses\CreateUserResponse;
use Softgeng\UploadPost\Data\Responses\CurrentUserResponse;
use Softgeng\UploadPost\Data\Responses\DeleteCommentResponse;
use Softgeng\UploadPost\Data\Responses\EditPostResponse;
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
use Softgeng\UploadPost\Data\Responses\PostActionResponse;
use Softgeng\UploadPost\Data\Responses\PostAnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\ProfileWebhookResponse;
use Softgeng\UploadPost\Data\Responses\QueueNextSlotResponse;
use Softgeng\UploadPost\Data\Responses\QueuePreviewResponse;
use Softgeng\UploadPost\Data\Responses\QueueSettingsResponse;
use Softgeng\UploadPost\Data\Responses\QueueSlotFullResponse;
use Softgeng\UploadPost\Data\Responses\RepostResponse;
use Softgeng\UploadPost\Data\Responses\RetryPostResponse;
use Softgeng\UploadPost\Data\Responses\ScheduledPostDetailsResponse;
use Softgeng\UploadPost\Data\Responses\ScheduledPostResponse;
use Softgeng\UploadPost\Data\Responses\ScheduledPostsResponse;
use Softgeng\UploadPost\Data\Responses\ScheduledThumbnailResponse;
use Softgeng\UploadPost\Data\Responses\StatusResponse;
use Softgeng\UploadPost\Data\Responses\ThreadsPublishingLimitResponse;
use Softgeng\UploadPost\Data\Responses\TikTokLocationsResponse;
use Softgeng\UploadPost\Data\Responses\TikTokMusicSearchResponse;
use Softgeng\UploadPost\Data\Responses\TikTokPublishingSettingsResponse;
use Softgeng\UploadPost\Data\Responses\TikTokTrendingMusicResponse;
use Softgeng\UploadPost\Data\Responses\TotalImpressionsResponse;
use Softgeng\UploadPost\Data\Responses\UnpublishPostResponse;
use Softgeng\UploadPost\Data\Responses\UploadResponse;
use Softgeng\UploadPost\Data\Responses\UserPreferencesResponse;
use Softgeng\UploadPost\Data\Responses\UserProfilesResponse;
use Softgeng\UploadPost\Data\Responses\UserResponse;
use Softgeng\UploadPost\Data\Responses\ValidateJwtResponse;
use Softgeng\UploadPost\Data\Responses\WebhookDeliveriesResponse;
use Softgeng\UploadPost\Data\Responses\WebhookDeliveryResponse;
use Softgeng\UploadPost\Data\Responses\WebhookSecretResponse;
use Softgeng\UploadPost\Data\Responses\YouTubeThumbnailResponse;
use Softgeng\UploadPost\Data\ScheduledPostsQueryData;
use Softgeng\UploadPost\Data\UploadDocumentData;
use Softgeng\UploadPost\Data\UploadPhotosData;
use Softgeng\UploadPost\Data\UploadTextData;
use Softgeng\UploadPost\Data\UploadVideoData;
use Softgeng\UploadPost\Data\WebhookDeliveriesQueryData;
use Softgeng\UploadPost\Enums\BenchmarkCategory;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\PostAction;
use Softgeng\UploadPost\Enums\QueueSlotsMode;
use Softgeng\UploadPost\Enums\TikTokMusicDateRange;
use Softgeng\UploadPost\Enums\TotalImpressionsMetric;
use Softgeng\UploadPost\Enums\TotalImpressionsPeriod;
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
        string $apiKey,
        ?UploadPostConfig $config = null,
        ?HttpFactory $httpFactory = null
    ): self {
        if (! $config instanceof UploadPostConfig) {
            return new self(new UploadPostConfig(apiKey: $apiKey), $httpFactory);
        }

        return new self(new UploadPostConfig(
            apiKey: $apiKey,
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

    public function getHistory(int|HistoryQueryData|null $page = null, ?int $limit = null): HistoryResponse
    {
        if ($page instanceof HistoryQueryData && $limit !== null) {
            throw new InvalidArgumentException('Pass limit inside HistoryQueryData.');
        }
        $query = $page instanceof HistoryQueryData
            ? $page
            : new HistoryQueryData(page: $page, limit: $limit);

        return HistoryResponse::fromArray(
            $this->get('/uploadposts/history', $query->toQuery())
        );
    }

    public function getAnalytics(string $profile_username, AnalyticsQueryData $query): AnalyticsResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return AnalyticsResponse::fromArray(
            $this->get('/analytics/'.rawurlencode($profile_username), $query->toQuery())
        );
    }

    /**
     * @param  list<Platform>  $platform  Empty means every connected platform
     * @param  list<TotalImpressionsMetric>  $metrics  When set, the response carries `metrics` instead of `total_impressions`
     */
    public function getTotalImpressions(
        string $profile_username,
        ?string $date = null,
        ?string $start_date = null,
        ?string $end_date = null,
        ?TotalImpressionsPeriod $period = null,
        array $platform = [],
        ?bool $breakdown = null,
        array $metrics = [],
    ): TotalImpressionsResponse {
        $this->requireNonBlank($profile_username, 'profile_username');

        return TotalImpressionsResponse::fromArray(
            $this->get('/uploadposts/total-impressions/'.rawurlencode($profile_username), $this->clean([
                'date' => $this->optionalDay($date, 'date'),
                'start_date' => $this->optionalDay($start_date, 'start_date'),
                'end_date' => $this->optionalDay($end_date, 'end_date'),
                'period' => $period?->value,
                'platform' => implode(',', $this->enumValues($platform, Platform::class, 'platform')),
                'breakdown' => $breakdown,
                'metrics' => implode(',', $this->enumValues($metrics, TotalImpressionsMetric::class, 'metrics')),
            ]))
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
     * @param  string|null  $cursor  The previous response's pagination next_cursor; not supported on LinkedIn
     * @param  string|null  $page_urn  LinkedIn only: the organization page to read
     */
    public function getMedia(
        Platform $platform,
        string $user,
        ?int $limit = null,
        ?string $cursor = null,
        ?string $page_urn = null,
    ): MediaResponse {
        $this->requireNonBlank($user, 'user');

        return MediaResponse::fromArray(
            $this->get('/uploadposts/media', $this->clean([
                'platform' => $platform->value,
                'user' => $user,
                'limit' => $limit,
                'cursor' => $cursor,
                'page_urn' => $page_urn,
            ]))
        );
    }

    public function getTikTokTrendingMusic(
        string $user,
        ?string $genre = null,
        ?string $country_code = null,
        ?TikTokMusicDateRange $date_range = null,
    ): TikTokTrendingMusicResponse {
        $this->requireNonBlank($user, 'user');

        return TikTokTrendingMusicResponse::fromArray($this->get('/uploadposts/tiktok/music/trending', $this->clean([
            'user' => $user,
            'genre' => $genre,
            'country_code' => $country_code,
            'date_range' => $date_range?->value,
        ])));
    }

    public function searchTikTokMusic(
        string $user,
        ?string $q = null,
        ?string $genre = null,
        ?string $country_code = null,
        ?TikTokMusicDateRange $date_range = null,
        ?int $limit = null,
    ): TikTokMusicSearchResponse {
        $this->requireNonBlank($user, 'user');

        return TikTokMusicSearchResponse::fromArray($this->get('/uploadposts/tiktok/music/search', $this->clean([
            'user' => $user,
            'q' => $q,
            'genre' => $genre,
            'country_code' => $country_code,
            'date_range' => $date_range?->value,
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
        Platform $platform,
        string $user,
        ?string $start_date = null,
        ?string $end_date = null,
        ?BenchmarkCategory $benchmark_category = null,
    ): AudienceResponse {
        $this->requireNonBlank($user, 'user');
        $start_date = $this->optionalDay($start_date, 'start_date');
        $end_date = $this->optionalDay($end_date, 'end_date');

        return AudienceResponse::fromArray(
            $this->get('/uploadposts/audience', $this->clean([
                'platform' => $platform->value,
                'user' => $user,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'benchmark_category' => $benchmark_category?->value,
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

    public function getScheduled(string $job_id): ScheduledPostDetailsResponse
    {
        $this->requireNonBlank($job_id, 'job_id');

        return ScheduledPostDetailsResponse::fromArray($this->get('/uploadposts/schedule/'.rawurlencode($job_id)));
    }

    /**
     * A 202 response carries `retry_after` while another request builds the thumbnail.
     */
    public function getScheduledThumbnail(string $job_id): ScheduledThumbnailResponse
    {
        $this->requireNonBlank($job_id, 'job_id');

        return ScheduledThumbnailResponse::fromArray(
            $this->get('/uploadposts/schedule/'.rawurlencode($job_id).'/thumbnail')
        );
    }

    /**
     * @param  array<array-key, mixed>|null  $platform_content  Per-platform text keyed by platform value, e.g. ['youtube' => ['title' => '…']]
     * @param  array<array-key, mixed>|null  $fields  Other upload options keyed by form field name; a null value removes the option
     */
    public function editScheduled(
        string $job_id,
        ?string $scheduled_date = null,
        ?string $timezone = null,
        ?string $title = null,
        ?string $caption = null,
        ?array $platform_content = null,
        ?array $fields = null,
        ?string $cover_image_base64 = null,
        ?bool $remove_cover = null,
    ): ScheduledPostResponse {
        $this->requireNonBlank($job_id, 'job_id');

        // PHP cannot type array keys and values, so check them here.
        if (array_filter($platform_content ?? [], static fn (mixed $content, mixed $platform): bool => ! is_array($content) || ! is_string($platform) || Platform::tryFrom($platform) === null, ARRAY_FILTER_USE_BOTH) !== []) {
            throw new InvalidArgumentException('platform_content must map platform values to text fields.');
        }

        if (array_filter(array_keys($fields ?? []), static fn (mixed $field): bool => ! is_string($field)) !== []) {
            throw new InvalidArgumentException('fields must be keyed by upload field name.');
        }

        $payload = $this->clean([
            'scheduled_date' => $scheduled_date,
            'timezone' => $timezone,
            'title' => $title,
            'caption' => $caption,
            'platform_content' => $platform_content ?: null,
            // null removes an option, so keep it; a blank string is unset.
            'fields' => array_filter($fields ?? [], static fn (mixed $value): bool => ! is_string($value) || trim($value) !== ''),
            'cover_image_base64' => $cover_image_base64,
            'remove_cover' => $remove_cover,
        ]);

        if (isset($payload['scheduled_date'])) {
            $this->validateIsoDate($scheduled_date, 'scheduled_date');
        }

        return ScheduledPostResponse::fromArray(
            $this->patch('/uploadposts/schedule/'.rawurlencode($job_id), $payload)
        );
    }

    public function getQueueSettings(string $profile_username): QueueSettingsResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return QueueSettingsResponse::fromArray(
            $this->get('/uploadposts/queue/settings', ['profile_username' => $profile_username])
        );
    }

    /**
     * @param  list<array{hour: int, minute: int}>|null  $slots  Fixed slots; sending them switches the queue to fixed mode
     * @param  list<int>|null  $days_of_week  0 is Monday, 6 is Sunday
     * @param  int|null  $auto_slots_count  Auto mode: how many hours per day
     * @param  list<Platform>|null  $auto_platforms  Auto mode: the networks to use
     * @param  bool|null  $refresh  Auto mode: recalculate the best times when their cache is old
     */
    public function updateQueueSettings(
        string $profile_username,
        ?string $timezone = null,
        ?array $slots = null,
        ?array $days_of_week = null,
        ?int $max_posts_per_slot = null,
        ?QueueSlotsMode $slots_mode = null,
        ?int $auto_slots_count = null,
        ?array $auto_platforms = null,
        ?bool $refresh = null,
    ): QueueSettingsResponse {
        $this->requireNonBlank($profile_username, 'profile_username');

        return QueueSettingsResponse::fromArray(
            $this->post('/uploadposts/queue/settings', $this->clean([
                'profile_username' => $profile_username,
                'timezone' => $timezone,
                'slots' => $this->checkedList($slots, static fn (mixed $slot): bool => is_array($slot) && is_int($slot['hour'] ?? null) && is_int($slot['minute'] ?? null), 'Each queue slot must contain an integer hour and minute.'),
                'days_of_week' => $this->checkedList($days_of_week, is_int(...), 'days_of_week must be a list of integers.'),
                'max_posts_per_slot' => $max_posts_per_slot,
                'slots_mode' => $slots_mode?->value,
                'auto_slots_count' => $auto_slots_count,
                'auto_platforms' => $auto_platforms === null ? null : $this->enumValues($auto_platforms, Platform::class, 'auto_platforms'),
                'refresh' => $refresh,
            ]))
        );
    }

    public function getQueuePreview(string $profile_username, ?int $count = null): QueuePreviewResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return QueuePreviewResponse::fromArray(
            $this->get(
                '/uploadposts/queue/preview',
                $this->clean(['profile_username' => $profile_username, 'count' => $count])
            )
        );
    }

    public function markQueueSlotFull(string $profile_username, string $slot_datetime): QueueSlotFullResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');
        $this->requireNonBlank($slot_datetime, 'slot_datetime');
        $this->validateIsoDate($slot_datetime, 'slot_datetime');

        return QueueSlotFullResponse::fromArray(
            $this->post('/uploadposts/queue/slot-full', [
                'profile_username' => $profile_username,
                'slot_datetime' => $slot_datetime,
            ])
        );
    }

    public function unmarkQueueSlotFull(string $profile_username, string $slot_datetime): QueueSlotFullResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');
        $this->requireNonBlank($slot_datetime, 'slot_datetime');
        $this->validateIsoDate($slot_datetime, 'slot_datetime');

        return QueueSlotFullResponse::fromArray(
            $this->delete('/uploadposts/queue/slot-full', [
                'profile_username' => $profile_username,
                'slot_datetime' => $slot_datetime,
            ])
        );
    }

    public function getNextAvailableSlot(string $profile_username): QueueNextSlotResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return QueueNextSlotResponse::fromArray(
            $this->get('/uploadposts/queue/next-slot', ['profile_username' => $profile_username])
        );
    }

    /**
     * The account behind the API key: email, plan, upload and AI Shorts allowances and preferences.
     */
    public function getCurrentUser(): CurrentUserResponse
    {
        return CurrentUserResponse::fromArray($this->get('/uploadposts/me'));
    }

    public function getAutoUpgrade(): AutoUpgradeResponse
    {
        return AutoUpgradeResponse::fromArray($this->get('/uploadposts/billing/auto-upgrade'));
    }

    /**
     * With enabled true, each profile created beyond the plan's limit charges the card for the next step without asking.
     */
    public function updateAutoUpgrade(bool $enabled): AutoUpgradeResponse
    {
        return AutoUpgradeResponse::fromArray($this->put('/uploadposts/billing/auto-upgrade', ['enabled' => $enabled]));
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
            'display_name' => $display_name,
        ])));
    }

    public function deleteUser(string $username): MessageResponse
    {
        $this->requireNonBlank($username, 'username');

        return MessageResponse::fromArray($this->delete('/uploadposts/users', ['username' => $username]));
    }

    /**
     * Changes the profile's dashboard label; the username never changes.
     *
     * @param  string|null  $display_name  Null or an empty string removes the label
     */
    public function renameUser(string $username, ?string $display_name): UserResponse
    {
        $this->requireNonBlank($username, 'username');

        return UserResponse::fromArray(
            $this->patch('/uploadposts/users/'.rawurlencode($username), ['display_name' => $display_name])
        );
    }

    /**
     * Unlinks one social account from a profile; the profile and its other accounts stay.
     */
    public function disconnectSocialAccount(string $profile_username, Platform $social_platform): MessageResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return MessageResponse::fromArray($this->delete('/uploadposts/users/social', [
            'profile_username' => $profile_username,
            'social_platform' => $social_platform->value,
        ]));
    }

    public function generateJwt(GenerateJwtData $data): JwtResponse
    {
        $body = $data->toArray();
        if (is_array($body['ui_labels'] ?? null)) {
            // Keys such as "0" and "1" would otherwise encode as a JSON list instead of an object.
            $body['ui_labels'] = (object) $body['ui_labels'];
        }

        return JwtResponse::fromArray($this->post('/uploadposts/users/generate-jwt', $body));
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

    /**
     * Sends a test delivery to the configured notification channels; it is logged with test true and never retried.
     */
    public function sendTestNotification(): MessageResponse
    {
        return MessageResponse::fromArray($this->post('/uploadposts/users/notifications/test'));
    }

    /**
     * Replaces the account webhook_secret right away; deploy the new one on the receiver first.
     */
    public function rotateWebhookSecret(): WebhookSecretResponse
    {
        return WebhookSecretResponse::fromArray($this->post('/uploadposts/users/webhook-secret'));
    }

    public function getProfileWebhook(string $profile_username): ProfileWebhookResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return ProfileWebhookResponse::fromArray(
            $this->get('/uploadposts/users/profile-webhook', ['profile_username' => $profile_username])
        );
    }

    /**
     * Routes one profile's events to their own URL, in addition to the account webhook.
     *
     * @param  array<int|string, mixed>|null  $webhook_events  Event => enabled map or list of events; empty is omitted (all events), null resets the filter
     */
    public function configureProfileWebhook(
        string $profile_username,
        string $webhook_url,
        ?array $webhook_events = [],
    ): ProfileWebhookResponse {
        $this->requireNonBlank($profile_username, 'profile_username');
        $this->requireNonBlank($webhook_url, 'webhook_url');

        $body = ['profile_username' => $profile_username, 'webhook_url' => $webhook_url];
        $events = $webhook_events === null ? null : (new NotificationConfigData(webhook_events: $webhook_events))->webhook_events;
        if ($events !== []) {
            $body['webhook_events'] = $events;
        }

        return ProfileWebhookResponse::fromArray($this->post('/uploadposts/users/profile-webhook', $body));
    }

    public function deleteProfileWebhook(string $profile_username): MessageResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return MessageResponse::fromArray(
            $this->delete('/uploadposts/users/profile-webhook', ['profile_username' => $profile_username])
        );
    }

    /**
     * Account and profile webhook deliveries of the last 7 days, newest first.
     */
    public function listWebhookDeliveries(?WebhookDeliveriesQueryData $query = null): WebhookDeliveriesResponse
    {
        return WebhookDeliveriesResponse::fromArray(
            $this->get('/uploadposts/webhooks/deliveries', $query?->toQuery() ?? [])
        );
    }

    public function getWebhookDelivery(string $delivery_id): WebhookDeliveryResponse
    {
        $this->requireNonBlank($delivery_id, 'delivery_id');

        return WebhookDeliveryResponse::fromArray(
            $this->get('/uploadposts/webhooks/deliveries/'.rawurlencode($delivery_id))
        );
    }

    /**
     * Sends a logged delivery again as a new delivery; check delivery status and attempts for the outcome.
     */
    public function redeliverWebhook(string $delivery_id): WebhookDeliveryResponse
    {
        $this->requireNonBlank($delivery_id, 'delivery_id');

        return WebhookDeliveryResponse::fromArray(
            $this->post('/uploadposts/webhooks/deliveries/'.rawurlencode($delivery_id).'/redeliver')
        );
    }

    public function getPostComments(CommentQueryData $data): CommentsResponse
    {
        return CommentsResponse::fromArray($this->get('/uploadposts/comments', $data->toQuery()));
    }

    public function createComment(CreateCommentData $data): CreateCommentResponse
    {
        if (self::isBlank($data->image)) {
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

    public function editPost(EditPostData $data): EditPostResponse
    {
        return EditPostResponse::fromArray($this->post('/uploadposts/posts/edit', $data->toArray()));
    }

    public function unpublishPost(Platform $platform, string $user, string $post_id): UnpublishPostResponse
    {
        $this->requireNonBlank($user, 'user');
        $this->requireNonBlank($post_id, 'post_id');

        return UnpublishPostResponse::fromArray($this->post('/uploadposts/posts/unpublish', [
            'platform' => $platform->value,
            'user' => $user,
            'post_id' => $post_id,
        ]));
    }

    /**
     * Retries the failed platforms of an upload, by request_id or by scheduled job_id.
     */
    public function retryPost(?string $request_id = null, ?string $job_id = null, ?string $scheduled_date = null): RetryPostResponse
    {
        $payload = $this->clean([
            'request_id' => $request_id,
            'job_id' => $job_id,
            'scheduled_date' => $scheduled_date,
        ]);
        if (isset($payload['scheduled_date'])) {
            $this->validateIsoDate($scheduled_date, 'scheduled_date');
        }

        return RetryPostResponse::fromArray($this->post('/uploadposts/posts/retry', $payload));
    }

    public function repost(
        Platform $platform,
        string $user,
        string $post_id,
        ?string $commentary = null,
        ?string $target_linkedin_page_id = null,
    ): RepostResponse {
        $this->requireNonBlank($user, 'user');
        $this->requireNonBlank($post_id, 'post_id');

        return RepostResponse::fromArray($this->post('/uploadposts/posts/repost', $this->clean([
            'platform' => $platform->value,
            'user' => $user,
            'post_id' => $post_id,
            'commentary' => $commentary,
            'target_linkedin_page_id' => $target_linkedin_page_id,
        ])));
    }

    /**
     * Bookmarks, unbookmarks or undoes a repost of a published post. Upload-Post documents these actions for X.
     */
    public function actOnPost(
        Platform $platform,
        string $user,
        string $post_id,
        PostAction $action,
        ?string $folder_id = null,
    ): PostActionResponse {
        $this->requireNonBlank($user, 'user');
        $this->requireNonBlank($post_id, 'post_id');

        return PostActionResponse::fromArray($this->post('/uploadposts/posts/action', $this->clean([
            'user' => $user,
            'platform' => $platform->value,
            'action' => $action->value,
            'post_id' => $post_id,
            'folder_id' => $folder_id,
        ])));
    }

    public function getFacebookPages(?string $profile = null): FacebookPagesResponse
    {
        return FacebookPagesResponse::fromArray(
            $this->get('/uploadposts/facebook/pages', $this->clean(['profile' => $profile]))
        );
    }

    public function getFacebookPage(string $profile_username): FacebookPageSelectionResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return FacebookPageSelectionResponse::fromArray(
            $this->get('/uploadposts/users/facebook-page', $this->clean(['profile_username' => $profile_username]))
        );
    }

    public function selectFacebookPage(string $facebook_page_id, string $profile_username): FacebookPagePinResponse
    {
        if (trim($facebook_page_id) === '' || trim($profile_username) === '') {
            throw new InvalidArgumentException('facebook_page_id and profile_username are required.');
        }

        return FacebookPagePinResponse::fromArray(
            $this->post('/uploadposts/users/facebook-page', $this->clean([
                'profile_username' => $profile_username,
                'facebook_page_id' => $facebook_page_id,
            ]))
        );
    }

    public function clearFacebookPage(string $profile_username): MessageResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return MessageResponse::fromArray(
            $this->delete('/uploadposts/users/facebook-page', $this->clean(['profile_username' => $profile_username]))
        );
    }

    public function getLinkedInPages(?string $profile = null): LinkedInPagesResponse
    {
        return LinkedInPagesResponse::fromArray(
            $this->get('/uploadposts/linkedin/pages', $this->clean(['profile' => $profile]))
        );
    }

    public function getLinkedInPage(string $profile_username): LinkedInPageSelectionResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return LinkedInPageSelectionResponse::fromArray(
            $this->get('/uploadposts/users/linkedin-page', $this->clean(['profile_username' => $profile_username]))
        );
    }

    public function selectLinkedInPage(string $linkedin_page_id, string $profile_username): LinkedInPagePinResponse
    {
        if (trim($linkedin_page_id) === '' || trim($profile_username) === '') {
            throw new InvalidArgumentException('linkedin_page_id and profile_username are required.');
        }

        return LinkedInPagePinResponse::fromArray(
            $this->post('/uploadposts/users/linkedin-page', $this->clean([
                'profile_username' => $profile_username,
                'linkedin_page_id' => $linkedin_page_id,
            ]))
        );
    }

    public function clearLinkedInPage(string $profile_username): MessageResponse
    {
        $this->requireNonBlank($profile_username, 'profile_username');

        return MessageResponse::fromArray(
            $this->delete('/uploadposts/users/linkedin-page', $this->clean(['profile_username' => $profile_username]))
        );
    }

    public function setYouTubeThumbnail(
        string $user,
        string $video_id,
        string|object|null $thumbnail = null,
        ?string $thumbnail_url = null,
    ): YouTubeThumbnailResponse {
        $this->requireNonBlank($user, 'user');
        $this->requireNonBlank($video_id, 'video_id');

        if (is_string($thumbnail) && preg_match('/^https?:\/\//i', trim($thumbnail)) === 1) {
            throw new InvalidArgumentException('thumbnail must be a local file input; use thumbnail_url for URLs.');
        }

        if (! self::isBlank($thumbnail)) {
            $media = Media::from($thumbnail);
            $media->validate('thumbnail');

            $payload = new MultipartPayload;
            $payload->field('user', $user)->field('video_id', $video_id)->field('thumbnail_url', $thumbnail_url)->media('thumbnail', $media);

            return YouTubeThumbnailResponse::fromArray(
                $this->multipart('/uploadposts/youtube/thumbnail', $payload->all())
            );
        }

        return YouTubeThumbnailResponse::fromArray($this->post('/uploadposts/youtube/thumbnail', $this->clean([
            'user' => $user,
            'video_id' => $video_id,
            'thumbnail_url' => $thumbnail_url,
        ])));
    }

    /** @phpstan-assert-if-false !null $value */
    private static function isBlank(mixed $value): bool
    {
        return $value === null || (is_string($value) && trim($value) === '');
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
            // Only transport failures and 5xx are transient; 4xx and 429 answers are returned as they are.
            $request = $request->retry(
                $this->config->retryTimes,
                $this->config->retrySleepMs,
                static fn (?Throwable $e): bool => $e instanceof ConnectionException
                    || ($e instanceof RequestException && $e->response->serverError()),
                throw: false,
            );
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
        // Upload-Post documents query booleans as true/false; PHP would send 1 and 0.
        $query = array_map(static fn (mixed $value): mixed => is_bool($value) ? ($value ? 'true' : 'false') : $value, $query);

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
    private function put(string $endpoint, array $body): array
    {
        return $this->send(fn () => $this->http(withRetry: false)->asJson()->put($endpoint, $body));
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
        } catch (RequestException $e) {
            // An HTTP error response, not a transport failure: report it as an API error.
            $response = $e->response;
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
        return array_filter($data, static fn (mixed $value): bool => $value !== [] && ! self::isBlank($value));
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

    /**
     * @param  array<mixed>|null  $items
     * @param  callable(mixed): bool  $valid
     * @return list<mixed>|null
     */
    private function checkedList(?array $items, callable $valid, string $message): ?array
    {
        if ($items !== null && array_filter($items, static fn (mixed $item): bool => ! $valid($item)) !== []) {
            throw new InvalidArgumentException($message);
        }

        return $items === null ? null : array_values($items);
    }

    /**
     * @param  array<mixed>  $items
     * @param  class-string<BackedEnum>  $enum
     * @return list<string|int>
     */
    private function enumValues(array $items, string $enum, string $field): array
    {
        $values = [];
        foreach ($items as $item) {
            if (! $item instanceof $enum) {
                throw new InvalidArgumentException("{$field} must be a list of ".substr((string) strrchr($enum, '\\'), 1).' values.');
            }

            $values[] = $item->value;
        }

        return $values;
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
