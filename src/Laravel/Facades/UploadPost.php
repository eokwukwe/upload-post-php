<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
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
use Softgeng\UploadPost\Support\UploadPostConfig;
use Softgeng\UploadPost\Testing\UploadPostFake;
use Softgeng\UploadPost\UploadPostClient;

/**
 * @method static UploadResponse uploadVideo(UploadVideoData $data)
 * @method static UploadResponse uploadPhotos(UploadPhotosData $data)
 * @method static UploadResponse uploadText(UploadTextData $data)
 * @method static UploadResponse uploadDocument(UploadDocumentData $data)
 * @method static StatusResponse getStatus(string $request_id)
 * @method static StatusResponse getJobStatus(string $job_id)
 * @method static HistoryResponse getHistory(int|HistoryQueryData $page = 1, int $limit = 10)
 * @method static AnalyticsResponse getAnalytics(string $profileUsername, ?AnalyticsQueryData $query = null)
 * @method static TotalImpressionsResponse getTotalImpressions(string $profileUsername, array<string, mixed> $query = [])
 * @method static PostAnalyticsResponse getPostAnalytics(string $request_id, ?Platform $platform = null)
 * @method static PostAnalyticsResponse getPostAnalyticsByPlatformId(string $platform_post_id, Platform $platform, string $user)
 * @method static CachedPostAnalyticsResponse getCachedPostAnalytics(string $user, ?Platform $platform = null, ?int $limit = null, ?string $cursor = null, ?string $since = null, ?string $until = null)
 * @method static PlatformMetricsResponse getPlatformMetrics()
 * @method static MediaResponse getMedia(Platform $platform, string $user, array<string, string> $query = [])
 * @method static ScheduledPostsResponse listScheduled(?ScheduledPostsQueryData $query = null)
 * @method static CancelScheduledPostResponse cancelScheduled(string $job_id)
 * @method static ScheduledPostResponse editScheduled(string $job_id, ?string $scheduled_date = null, ?string $timezone = null, ?string $title = null, ?string $caption = null)
 * @method static QueueSettingsResponse getQueueSettings(string $profileUsername)
 * @method static QueueSettingsResponse updateQueueSettings(string $profileUsername, array<string, mixed> $settings = [])
 * @method static QueuePreviewResponse getQueuePreview(string $profileUsername, ?int $count = null)
 * @method static QueueSlotFullResponse markQueueSlotFull(string $profileUsername, string $slotDatetime)
 * @method static QueueSlotFullResponse unmarkQueueSlotFull(string $profileUsername, string $slotDatetime)
 * @method static QueueNextSlotResponse getNextAvailableSlot(string $profileUsername)
 * @method static UserProfilesResponse listUsers()
 * @method static CreateUserResponse createUser(string $username, ?string $display_name = null)
 * @method static UserResponse getUser(string $username)
 * @method static MessageResponse deleteUser(string $username)
 * @method static JwtResponse generateJwt(GenerateJwtData $data)
 * @method static ValidateJwtResponse validateJwt(string $jwt)
 * @method static UserPreferencesResponse getUserPreferences()
 * @method static UserPreferencesResponse updateUserPreferences(WeekStartDay $weekStartDay)
 * @method static NotificationConfigResponse getNotificationConfig()
 * @method static NotificationConfigResponse deleteNotificationConfig()
 * @method static NotificationConfigResponse configureNotifications(NotificationConfigData $data)
 * @method static NotificationConfigResponse configureWebhook(string $webhook_url, array<int|string, mixed> $webhook_events = [])
 * @method static CommentsResponse getPostComments(CommentQueryData $data)
 * @method static CreateCommentResponse createComment(CreateCommentData $data)
 * @method static DeleteCommentResponse deleteComment(DeleteCommentData $data)
 * @method static CommentActionResponse actOnComment(CommentActionData $data)
 * @method static FacebookPagesResponse getFacebookPages(?string $profile = null)
 * @method static FacebookPageSelectionResponse getFacebookPage(string $profileUsername)
 * @method static FacebookPagePinResponse selectFacebookPage(string $pageId, string $profileUsername)
 * @method static MessageResponse clearFacebookPage(string $profileUsername)
 * @method static LinkedInPagesResponse getLinkedInPages(?string $profile = null)
 * @method static LinkedInPageSelectionResponse getLinkedInPage(string $profileUsername)
 * @method static LinkedInPagePinResponse selectLinkedInPage(string $pageId, string $profileUsername)
 * @method static MessageResponse clearLinkedInPage(string $profileUsername)
 * @method static TikTokTrendingMusicResponse getTikTokTrendingMusic(string $user, ?string $genre = null, ?string $countryCode = null, ?TikTokMusicDateRange $dateRange = null)
 * @method static TikTokMusicSearchResponse searchTikTokMusic(string $user, ?string $q = null, ?string $genre = null, ?string $countryCode = null, ?TikTokMusicDateRange $dateRange = null, ?int $limit = null)
 * @method static TikTokLocationsResponse getTikTokLocations(string $user, string $q)
 * @method static TikTokPublishingSettingsResponse getTikTokPublishingSettings(string $user)
 * @method static InstagramPublishingLimitResponse getInstagramPublishingLimit(string $user, ?bool $refresh = null)
 * @method static ThreadsPublishingLimitResponse getThreadsPublishingLimit(string $user, ?bool $refresh = null)
 * @method static AudienceResponse getAudience(string $user, ?string $startDate = null, ?string $endDate = null, ?BenchmarkCategory $benchmarkCategory = null, Platform $platform = Platform::TikTok)
 * @method static YouTubeThumbnailResponse setYouTubeThumbnail(string $user, string $videoId, string|object|null $thumbnail = null, ?string $thumbnailUrl = null)
 */
final class UploadPost extends Facade
{
    /**
     * @param  array<string, mixed>|callable  $responses
     */
    public static function fake(array|callable $responses = []): UploadPostFake
    {
        $fake = UploadPostFake::make(
            $responses,
            UploadPostConfig::fromArray(config('upload-post')),
        );

        app()->instance(UploadPostFake::class, $fake);
        app()->instance(UploadPostClient::class, $fake->client());

        self::swap($fake->client());

        return $fake;
    }

    protected static function getFacadeAccessor(): string
    {
        return UploadPostClient::class;
    }
}
