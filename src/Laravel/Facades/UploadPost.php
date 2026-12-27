<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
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
 * @method static HistoryResponse getHistory(int|HistoryQueryData|null $page = null, ?int $limit = null)
 * @method static AnalyticsResponse getAnalytics(string $profile_username, AnalyticsQueryData $query)
 * @method static TotalImpressionsResponse getTotalImpressions(string $profile_username, ?string $date = null, ?string $start_date = null, ?string $end_date = null, ?TotalImpressionsPeriod $period = null, list<Platform> $platform = [], ?bool $breakdown = null, list<TotalImpressionsMetric> $metrics = [])
 * @method static PostAnalyticsResponse getPostAnalytics(string $request_id, ?Platform $platform = null)
 * @method static PostAnalyticsResponse getPostAnalyticsByPlatformId(string $platform_post_id, Platform $platform, string $user)
 * @method static CachedPostAnalyticsResponse getCachedPostAnalytics(string $user, ?Platform $platform = null, ?int $limit = null, ?string $cursor = null, ?string $since = null, ?string $until = null)
 * @method static PlatformMetricsResponse getPlatformMetrics()
 * @method static MediaResponse getMedia(Platform $platform, string $user, ?int $limit = null, ?string $cursor = null, ?string $page_urn = null)
 * @method static ScheduledPostsResponse listScheduled(?ScheduledPostsQueryData $query = null)
 * @method static CancelScheduledPostResponse cancelScheduled(string $job_id)
 * @method static ScheduledPostDetailsResponse getScheduled(string $job_id)
 * @method static ScheduledThumbnailResponse getScheduledThumbnail(string $job_id)
 * @method static ScheduledPostResponse editScheduled(string $job_id, ?string $scheduled_date = null, ?string $timezone = null, ?string $title = null, ?string $caption = null, array<array-key, mixed>|null $platform_content = null, array<array-key, mixed>|null $fields = null, ?string $cover_image_base64 = null, ?bool $remove_cover = null)
 * @method static QueueSettingsResponse getQueueSettings(string $profile_username)
 * @method static QueueSettingsResponse updateQueueSettings(string $profile_username, ?string $timezone = null, list<array{hour: int, minute: int}>|null $slots = null, list<int>|null $days_of_week = null, ?int $max_posts_per_slot = null, ?QueueSlotsMode $slots_mode = null, ?int $auto_slots_count = null, list<Platform>|null $auto_platforms = null, ?bool $refresh = null)
 * @method static QueuePreviewResponse getQueuePreview(string $profile_username, ?int $count = null)
 * @method static QueueSlotFullResponse markQueueSlotFull(string $profile_username, string $slot_datetime)
 * @method static QueueSlotFullResponse unmarkQueueSlotFull(string $profile_username, string $slot_datetime)
 * @method static QueueNextSlotResponse getNextAvailableSlot(string $profile_username)
 * @method static CurrentUserResponse getCurrentUser()
 * @method static AutoUpgradeResponse getAutoUpgrade()
 * @method static AutoUpgradeResponse updateAutoUpgrade(bool $enabled)
 * @method static UserProfilesResponse listUsers()
 * @method static CreateUserResponse createUser(string $username, ?string $display_name = null)
 * @method static UserResponse getUser(string $username)
 * @method static MessageResponse deleteUser(string $username)
 * @method static UserResponse renameUser(string $username, ?string $display_name)
 * @method static MessageResponse disconnectSocialAccount(string $profile_username, Platform $social_platform)
 * @method static JwtResponse generateJwt(GenerateJwtData $data)
 * @method static ValidateJwtResponse validateJwt(string $jwt)
 * @method static UserPreferencesResponse getUserPreferences()
 * @method static UserPreferencesResponse updateUserPreferences(WeekStartDay $weekStartDay)
 * @method static NotificationConfigResponse getNotificationConfig()
 * @method static NotificationConfigResponse deleteNotificationConfig()
 * @method static NotificationConfigResponse configureNotifications(NotificationConfigData $data)
 * @method static NotificationConfigResponse configureWebhook(string $webhook_url, array<int|string, mixed> $webhook_events = [])
 * @method static MessageResponse sendTestNotification()
 * @method static WebhookSecretResponse rotateWebhookSecret()
 * @method static ProfileWebhookResponse getProfileWebhook(string $profile_username)
 * @method static ProfileWebhookResponse configureProfileWebhook(string $profile_username, string $webhook_url, array<int|string, mixed>|null $webhook_events = [])
 * @method static MessageResponse deleteProfileWebhook(string $profile_username)
 * @method static WebhookDeliveriesResponse listWebhookDeliveries(?WebhookDeliveriesQueryData $query = null)
 * @method static WebhookDeliveryResponse getWebhookDelivery(string $delivery_id)
 * @method static WebhookDeliveryResponse redeliverWebhook(string $delivery_id)
 * @method static CommentsResponse getPostComments(CommentQueryData $data)
 * @method static CreateCommentResponse createComment(CreateCommentData $data)
 * @method static DeleteCommentResponse deleteComment(DeleteCommentData $data)
 * @method static CommentActionResponse actOnComment(CommentActionData $data)
 * @method static EditPostResponse editPost(EditPostData $data)
 * @method static UnpublishPostResponse unpublishPost(Platform $platform, string $user, string $post_id)
 * @method static RetryPostResponse retryPost(?string $request_id = null, ?string $job_id = null, ?string $scheduled_date = null)
 * @method static RepostResponse repost(Platform $platform, string $user, string $post_id, ?string $commentary = null, ?string $target_linkedin_page_id = null)
 * @method static PostActionResponse actOnPost(Platform $platform, string $user, string $post_id, PostAction $action, ?string $folder_id = null)
 * @method static FacebookPagesResponse getFacebookPages(?string $profile = null)
 * @method static FacebookPageSelectionResponse getFacebookPage(string $profile_username)
 * @method static FacebookPagePinResponse selectFacebookPage(string $facebook_page_id, string $profile_username)
 * @method static MessageResponse clearFacebookPage(string $profile_username)
 * @method static LinkedInPagesResponse getLinkedInPages(?string $profile = null)
 * @method static LinkedInPageSelectionResponse getLinkedInPage(string $profile_username)
 * @method static LinkedInPagePinResponse selectLinkedInPage(string $linkedin_page_id, string $profile_username)
 * @method static MessageResponse clearLinkedInPage(string $profile_username)
 * @method static TikTokTrendingMusicResponse getTikTokTrendingMusic(string $user, ?string $genre = null, ?string $country_code = null, ?TikTokMusicDateRange $date_range = null)
 * @method static TikTokMusicSearchResponse searchTikTokMusic(string $user, ?string $q = null, ?string $genre = null, ?string $country_code = null, ?TikTokMusicDateRange $date_range = null, ?int $limit = null)
 * @method static TikTokLocationsResponse getTikTokLocations(string $user, string $q)
 * @method static TikTokPublishingSettingsResponse getTikTokPublishingSettings(string $user)
 * @method static InstagramPublishingLimitResponse getInstagramPublishingLimit(string $user, ?bool $refresh = null)
 * @method static ThreadsPublishingLimitResponse getThreadsPublishingLimit(string $user, ?bool $refresh = null)
 * @method static AudienceResponse getAudience(Platform $platform, string $user, ?string $start_date = null, ?string $end_date = null, ?BenchmarkCategory $benchmark_category = null)
 * @method static YouTubeThumbnailResponse setYouTubeThumbnail(string $user, string $video_id, string|object|null $thumbnail = null, ?string $thumbnail_url = null)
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
