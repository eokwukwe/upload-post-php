# upload-post-php SDK

[![Tests](https://github.com/eokwukwe/upload-post-php/actions/workflows/tests.yml/badge.svg)](https://github.com/eokwukwe/upload-post-php/actions/workflows/tests.yml)
[![Coverage](https://codecov.io/github/eokwukwe/upload-post-php/graph/badge.svg?token=A99S78ONJ7)](https://codecov.io/github/eokwukwe/upload-post-php)

PHP SDK for the Upload-Post API, with support for media uploads, scheduling, analytics, and optional Laravel integration.

## Installation

### Requirements

- PHP 8.3 or higher
- Laravel 12 or 13 components (`illuminate/http` and `illuminate/support`)
- Composer

Install the package with Composer:

```bash
composer require softgeng/upload-post-php
```

To install directly from GitHub before a tagged release is available, add the repository to your application's `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/eokwukwe/upload-post-php.git"
    }
  ],
  "require": {
    "softgeng/upload-post-php": "dev-main"
  },
  "minimum-stability": "dev",
  "prefer-stable": true
}
```

## Supported Platforms

The SDK currently exposes the following social platforms through the `Platform` enum:

| Platform | Enum case | Video | Photos | Text | Documents |
| --- | --- | :---: | :---: | :---: | :---: |
| TikTok | `Platform::TikTok` | Yes | Yes | No | No |
| Instagram | `Platform::Instagram` | Yes | Yes | No | No |
| YouTube | `Platform::YouTube` | Yes | No | No | No |
| LinkedIn | `Platform::LinkedIn` | Yes | Yes | Yes | Yes |
| Facebook | `Platform::Facebook` | Yes | Yes | Yes | No |
| Threads | `Platform::Threads` | Yes | Yes | Yes | No |
| X (Twitter) | `Platform::X` | Yes | Yes | Yes | No |

This table describes the platforms currently implemented by this SDK. The upstream Upload-Post API may add platforms before they are exposed here. Platform-specific account, media, and destination requirements still apply.

## Plain PHP Usage

```php
use Softgeng\UploadPost\UploadPostClient;
use Softgeng\UploadPost\Support\UploadPostConfig;
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\UploadVideoData;
use Softgeng\UploadPost\Enums\Platform;

$client = new UploadPostClient(new UploadPostConfig(
    apiKey: $_ENV['UPLOAD_POST_API_KEY'],
));

$response = $client->uploadVideo(new UploadVideoData(
    video: __DIR__ . '/video.mp4',
    common: new CommonUploadData(
        user: 'my-profile',
        platform: [Platform::TikTok, Platform::Instagram],
        title: 'Uploaded from PHP',
        description: 'Standalone PHP usage',
        async_upload: true,
    ),
    idempotency_key: 'unique-upload-key',
));

$requestId = $response->request_id;
```

Use `external_id` to correlate an upload with a record in your own system. It is distinct from `request_id`, which identifies the API request:

```php
$common = new CommonUploadData(
    user: 'my-profile',
    platform: [Platform::Instagram],
    title: 'Uploaded from PHP',
    external_id: 'post_123',
    is_ai_generated: true,
    paid_partnership: false,
);
```

Every upload requires `platform`. The SDK sends one `platform[]` entry per destination. Documents take `platform: [Platform::LinkedIn]` directly. Other uploads take it in `CommonUploadData`. You can omit `options` to use API defaults. Only selected destinations may have options.

Keep shared defaults in `CommonUploadData`, including `thumbnail` and `thumbnail_url`; Upload-Post decides which platforms use them. Group overrides by platform, for example `['options' => ['youtube' => ['privacyStatus' => 'private']]]`. `toArray()` preserves the groups. Only multipart serialization flattens them.

```php
use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Data\Platforms\TikTokOptions;

$options = new PlatformOptions(
    tiktok: new TikTokOptions(
        tiktok_music_id: 'music-123',
        tiktok_location_id: 'location-456',
        tiktok_location_name: 'Lekki Conservation Centre',
    ),
);
```

You can also use the static convenience constructor:

```php
$client = UploadPostClient::make($_ENV['UPLOAD_POST_API_KEY']);
```

Request DTOs can also be created from arrays, which is useful when building them from validated request data. Constructors and client methods take enum cases such as `Platform::TikTok`; `fromArray()` also accepts the exact API values, such as `'tiktok'`, and rejects anything else:

```php
$response = $client->uploadVideo(UploadVideoData::fromArray([
    'video' => $request->file('video'),
    'user' => $request->string('user')->toString(),
    'platform' => $request->input('platform', []),
    'title' => $request->string('title')->toString(),
    'async_upload' => true,
    'idempotency_key' => $request->header('X-Idempotency-Key'),
]));
```

DTOs can be converted back to arrays when you need to store, inspect, or transform request data:

```php
$payload = UploadVideoData::fromArray($validated)->toArray();
```

## Upload Examples

Text posts:

```php
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Data\Platforms\LinkedInOptions;
use Softgeng\UploadPost\Data\Platforms\XOptions;
use Softgeng\UploadPost\Data\UploadTextData;
use Softgeng\UploadPost\Enums\Platform;

$response = $client->uploadText(new UploadTextData(
    common: new CommonUploadData(
        user: 'my-profile',
        platform: [Platform::X, Platform::LinkedIn],
        title: 'Posted from PHP',
        async_upload: true,
    ),
    link_url: 'https://example.com',
    options: new PlatformOptions(
        x: new XOptions(x_long_text_as_post: true),
        linkedin: new LinkedInOptions(visibility: \Softgeng\UploadPost\Enums\LinkedInVisibility::Public),
    ),
));
```

Photo posts:

```php
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\UploadPhotosData;
use Softgeng\UploadPost\Enums\Platform;

$response = $client->uploadPhotos(new UploadPhotosData(
    photos: [
        __DIR__ . '/photo-1.jpg',
        'https://example.com/photo-2.jpg',
    ],
    common: new CommonUploadData(
        user: 'my-profile',
        platform: [Platform::Instagram, Platform::Facebook],
        title: 'Photo post',
    ),
));
```

TikTok photo settings and Facebook photo media types are configured through `PlatformOptions`. Options are accepted only for selected platforms:

```php
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Data\Platforms\FacebookOptions;
use Softgeng\UploadPost\Data\Platforms\TikTokOptions;
use Softgeng\UploadPost\Data\UploadPhotosData;
use Softgeng\UploadPost\Enums\FacebookMediaType;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\TikTokPostMode;
use Softgeng\UploadPost\Enums\TikTokPrivacyLevel;

$response = $client->uploadPhotos(new UploadPhotosData(
    photos: [__DIR__ . '/photo.jpg'],
    common: new CommonUploadData(
        user: 'my-profile',
        platform: [Platform::TikTok, Platform::Facebook],
        title: 'Photo post',
    ),
    options: new PlatformOptions(
        tiktok: new TikTokOptions(
            privacy_level: TikTokPrivacyLevel::PublicToEveryone,
            post_mode: TikTokPostMode::DirectPost,
        ),
        facebook: new FacebookOptions(facebook_media_type: FacebookMediaType::Posts),
    ),
));
```

Each YouTube subtitle track takes a BCP-47 language code and exactly one source: `file` for a local or uploaded file, or `url` for a public HTTP(S) URL. Omit `name` to use the language code or pass `name: ''` for YouTube's default unnamed track.

```php
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Data\Platforms\YouTubeOptions;
use Softgeng\UploadPost\Data\UploadVideoData;
use Softgeng\UploadPost\Data\YouTubeSubtitleData;
use Softgeng\UploadPost\Enums\Platform;

$response = $client->uploadVideo(new UploadVideoData(
    video: __DIR__ . '/video.mp4',
    common: new CommonUploadData(
        user: 'my-profile',
        platform: [Platform::YouTube],
        title: 'Product walkthrough',
    ),
    options: new PlatformOptions(youtube: new YouTubeOptions(youtube_subtitles: [
            new YouTubeSubtitleData(
                language: 'en',
                file: __DIR__ . '/subtitles-en.srt',
                name: 'English',
            ),
            new YouTubeSubtitleData(language: 'es', url: 'https://example.com/es.vtt', name: ''),
        ])),
));
```

For Facebook video results, check `thumbnail_set` separately from `success`. A published video can have `thumbnail_set === false` and a reason in `thumbnail_error`. A `null` status means Upload-Post did not report the outcome.

For Threads posts, `threads_is_made_with_ai` overrides the shared `is_ai_generated` label. When sharing to Instagram Stories, check `crossreshare_to_ig_status` on the Threads status result or history item. `ThreadsCrossreshareStatus::Failed` can accompany a successful Threads post.

LinkedIn documents:

```php
use Softgeng\UploadPost\Data\PlatformOptions;
use Softgeng\UploadPost\Data\Platforms\LinkedInOptions;
use Softgeng\UploadPost\Data\UploadDocumentData;
use Softgeng\UploadPost\Enums\Platform;

$response = $client->uploadDocument(new UploadDocumentData(
    platform: [Platform::LinkedIn],
    document: __DIR__ . '/deck.pdf',
    user: 'my-profile',
    title: 'Quarterly update',
    description: 'Uploaded from PHP',
    first_comment: 'Questions are welcome below.',
    options: new PlatformOptions(
        linkedin: new LinkedInOptions(
            visibility: \Softgeng\UploadPost\Enums\LinkedInVisibility::Public,
            linkedin_first_comment: 'Download the supporting resources from our website.',
        ),
    ),
));
```

The `video` input and every item in the `photos` array accept local file path strings, `SplFileInfo`, Laravel/Symfony uploaded file objects, or public `http(s)` URLs. Document uploads accept the same inputs.

File-only inputs accept local file path strings, `SplFileInfo`, and Laravel/Symfony uploaded file objects, but not URLs: `YouTubeSubtitleData::$file`, Instagram's and Facebook's `cover_image`, Facebook's `facebook_thumbnail`, TikTok's `tiktok_cover_image`, LinkedIn's `linkedin_subtitles`, the `thumbnail` of `setYouTubeThumbnail()` and `CreateCommentData::$image`. For URLs, use `YouTubeSubtitleData::$url`, `cover_url`, `thumbnail_url`, `tiktok_cover_image_url`, `linkedin_subtitles_url` or `image_url`.

Options are only accepted for platforms selected in the upload's `platform`. Every non-blank field you set is sent with its documented multipart name, whatever the upload or media type; Upload-Post decides whether it applies and answers with its own error or ignores it. Closed choices take enums:

| Option | Values |
| --- | --- |
| `privacy_level`, `post_mode` | `TikTokPrivacyLevel`, `TikTokPostMode` |
| `share_mode` | `CUSTOM`, `TRIAL_REELS_SHARE_TO_FOLLOWERS_IF_LIKED`, `TRIAL_REELS_DONT_SHARE_TO_FOLLOWERS` |
| `license` | `youtube`, `creativeCommon` |
| `facebook_media_type` | `POSTS`, `REELS`, `STORIES`, `VIDEO` |
| `facebook_unpublished_content_type` | `DRAFT`, `INLINE_CREATED`, `ADS_POST` |
| `threads_reply_control` | `ThreadsReplyControl` |

Instagram and Facebook share the `cover_url` and `cover_image` keys, which are sent once, so a key set on both must have the same value.

Video, photo, and text upload DTOs accept an optional `idempotency_key`, which is sent as the `X-Idempotency-Key` header to prevent duplicate uploads when a request is retried. A replayed upload answers with `idempotent_replay: true`. Reads and keyed uploads are retried only after connection failures and 5xx responses, never after 4xx or 429.

## Request Validation

Request DTOs check only structure and types during construction. Invalid data throws PHP's `InvalidArgumentException` before an HTTP request is sent. The SDK checks:

- Types and shapes: strings, booleans, integers, enum values, lists, objects, and unknown fields.
- `user` and at least one platform for video, photo, and text uploads.
- At least one photo for photo uploads, and valid media inputs for `video`, `photos`, `document`, and `thumbnail`.
- Document uploads require LinkedIn only, `user`, `title`, and `document`.
- Destinations each endpoint accepts: photo uploads do not support YouTube, and text uploads support LinkedIn, Facebook, Threads, and X.
- Options only for selected platforms, and file-only inputs without URLs.
- One value per shared key: `cover_url` and `cover_image` set on both Instagram and Facebook must match.
- Each `YouTubeSubtitleData` track is either a `file` or a `url`.
- ISO 8601 format for `scheduled_date` and the date filters, and a Unix timestamp or ISO 8601 date for `facebook_backdated_time`. Calendar validity is left to Upload-Post.
- The required fields of the other request DTOs, such as `platform` and `user` on comment requests.

Blank optional values, including whitespace-only strings and empty lists, count as unset and are not sent.

Upload-Post checks everything else, such as other field combinations, media-type rules, Stories or Reels restrictions, and length limits, and answers with its own error.

- For LinkedIn Company Page targeting, pass lists such as `linkedin_target_geo_locations: ['urn:li:geo:103644278']`. `fromArray()` also accepts CSV or JSON lists and a JSON object for `linkedin_target_entities`. Set `linkedin_target_check_audience: true` to request `audience_count` on the LinkedIn result.
- Pass `facebook_targeting` and `facebook_feed_targeting` as associative arrays, such as `['geo_locations' => ['countries' => ['GB']]]`. `fromArray()` also accepts JSON objects.
- X video uploads support both URL-based and inline subtitles.

Upload-Post checks account access, provider permissions, current platform limits, and media processing. Catch `Softgeng\UploadPost\Exceptions\UploadPostException` for API errors. HTTP 422 raises its subclass `UploadPostValidationException` by default. With `throwOnValidation: false`, HTTP 422 still throws the base exception, as HTTP 400 does.

Use `$e->getMessage()`, `$e->status`, and `$e->payload` for the message, HTTP status, and full decoded response. `$e->error_code` and `$e->request_id` default to `null` when absent. Uploads and API exceptions expose `results` keyed by platform, for example `$response->results->youtube?->url` and `$e->results->linkedin?->error`. Status responses and retry attempts return `results` as a list, the way the API sends them, so read each entry's `platform`, for example `$status->results[0]->post_url`.

Each platform property is `null` when that platform has no result. `foreach ($response->results as $platform => $result)` visits each platform that has one. Results for platforms the SDK doesn't support stay in `$response->toArray()` and `$e->payload`.

An HTTP 200 upload can still fail on individual platforms. Check `$response->results` before retrying so you don't publish twice to destinations that succeeded.

## Other API Methods

The client also supports:

- `getStatus()` and `getJobStatus()`
- `getHistory()` (use `HistoryQueryData` for platform, `HistoryStatus`, profile, request/job, external-id, and date filters)
- `getAnalytics()` (pass an `AnalyticsQueryData` with at least one platform, plus the Facebook `page_id` and `days` or the LinkedIn `page_urn` filters as needed), `getTotalImpressions()` (filter by `date`, `start_date`/`end_date` or a `TotalImpressionsPeriod`, a list of `Platform` values and `TotalImpressionsMetric` values), `getPostAnalytics()` (optionally filtered by platform), `getCachedPostAnalytics()` (stored per-post metrics in bulk, paged with `cursor`), and `getPlatformMetrics()`
- `getTikTokTrendingMusic()`, `searchTikTokMusic()`, and `getTikTokLocations()` for TikTok music and place pickers
- `getTikTokPublishingSettings()`, `getInstagramPublishingLimit()`, `getThreadsPublishingLimit()`, and `getAudience(Platform::TikTok, 'profile')` for current-platform publishing and audience limits
- `listScheduled()` (use `ScheduledPostsQueryData` for profile, date-range, limit, and offset filters), `getScheduled()`, `getScheduledThumbnail()` (a `202` answer carries `retry_after`), `editScheduled()` (text, date, `platform_content`, `fields` where `null` removes an option, `cover_image_base64` and `remove_cover`), and `cancelScheduled()`
- `getQueueSettings()`, `updateQueueSettings()` (fixed `slots`, or `slots_mode: QueueSlotsMode::Auto` with `auto_slots_count` and `auto_platforms`), `getQueuePreview()`, `markQueueSlotFull()`, `unmarkQueueSlotFull()`, and `getNextAvailableSlot()`
- `listUsers()`, `getUser()`, `createUser()` (with an optional `display_name`), `deleteUser()`, `renameUser()` (sets or removes `display_name`), `disconnectSocialAccount()` (unlinks one platform), `generateJwt()`, and `validateJwt()`
- `getUserPreferences()`, `updateUserPreferences(WeekStartDay::Monday)`, `getNotificationConfig()`, `deleteNotificationConfig()`, `configureNotifications()`, and `configureWebhook()`
- `sendTestNotification()`, `rotateWebhookSecret()`, per-profile webhooks, and the webhook delivery log (see [Webhook Notifications](#webhook-notifications))
- `getCurrentUser()`, `getAutoUpgrade()`, and `updateAutoUpgrade()` (see [Account and Billing](#account-and-billing))
- `getPostComments()`, `createComment()`, `deleteComment()`, and `actOnComment()`
- `editPost()`, `unpublishPost()`, `retryPost()`, `repost()`, and `actOnPost()` for published posts (see [Published posts](#published-posts))
- Page helpers for Facebook and LinkedIn
- YouTube thumbnail updates

### Comments

Comments use the same platform-aware API for Instagram, Facebook, YouTube, LinkedIn, TikTok, X, and Threads. Pass a request DTO; the SDK checks types and required fields before making a request:

```php
use Softgeng\UploadPost\Data\CommentActionData;
use Softgeng\UploadPost\Data\CommentQueryData;
use Softgeng\UploadPost\Data\CreateCommentData;
use Softgeng\UploadPost\Enums\CommentAction;
use Softgeng\UploadPost\Enums\Platform;

$comments = $client->getPostComments(new CommentQueryData(
    user: 'profile',
    platform: Platform::TikTok,
    post_id: '7401234567890123456',
    comment_id: '7401234567890999888', // Optional: list replies below this TikTok comment.
));

$created = $client->createComment(new CreateCommentData(
    user: 'profile',
    platform: Platform::TikTok,
    post_id: '7401234567890123456',
    comment_id: '7401234567890999888', // Optional: makes this a reply.
    message: 'Thanks!',
));

$moderated = $client->actOnComment(new CommentActionData(
    user: 'profile',
    platform: Platform::TikTok,
    comment_id: '7401234567890999888',
    post_id: '7401234567890123456',
    action: CommentAction::Hide,
));
```

Every comment DTO requires `platform` and `user`; `DeleteCommentData` also requires `comment_id` and `CommentActionData` an `action`. The SDK does not check which targets, fields or actions a platform accepts: Upload-Post answers with its own error. For example, TikTok needs `post_id` even for replies, LinkedIn deletes need `post_id`, and each platform supports its own moderation verbs. `target_linkedin_page_id` picks the LinkedIn identity, and TikTok `image_url` (or a local `image` file, sent as multipart) posts an image comment, which makes `message` optional. `createComment()` returns `CreateCommentResponse` (`id`, `platform`, TikTok `result->comment_id`, X `warnings`), `deleteComment()` returns `DeleteCommentResponse` (`deleted_id` on Threads), and `actOnComment()` returns `CommentActionResponse`, whose echoed `action` is a `CommentAction`.

### Published posts

```php
use Softgeng\UploadPost\Data\EditPostData;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\PostAction;

// Facebook takes message, X takes text and LinkedIn takes commentary; YouTube keeps its own field names.
$edited = $client->editPost(new EditPostData(
    platform: Platform::X,
    user: 'profile',
    post_id: '1234567890123456789',
    text: 'Corrected post',
));
$newId = $edited->post_id; // X gives every edit a new id.

$client->unpublishPost(Platform::YouTube, 'profile', 'dQw4w9WgXcQ');
$retry = $client->retryPost(request_id: 'req_123'); // Poll getStatus() with $retry->request_id.
$client->repost(Platform::LinkedIn, 'profile', 'urn:li:share:123', commentary: 'Worth sharing');
$client->actOnPost(Platform::X, 'profile', '1861234567890123456', PostAction::Bookmark);
```

Upload-Post decides which platforms each action supports and answers with its own error otherwise. For example, Instagram and TikTok posts cannot be edited or unpublished. `retryPost()` takes a `request_id` or a scheduled `job_id`, and `scheduled_date` only with `job_id`.

## Webhook Notifications

You can configure Upload-Post notifications programmatically. For the common webhook-only case, use `configureWebhook()`:

```php
$response = $client->configureWebhook('https://example.com/upload-post/webhook');

$configured = $response->success;
$notifications = $response->notifications;
```

When you omit `webhook_events`, Upload-Post enables its default events. Opt-in events such as `comment_received` and `dm_received` arrive only when you list them. `WebhookEvent` lists every documented event for autocomplete, and plain strings work for events Upload-Post adds later. Pass a list of events to enable, or a map of event => `true`/`false`.

```php
use Softgeng\UploadPost\Enums\WebhookEvent;

$response = $client->configureWebhook('https://example.com/upload-post/webhook', [
    WebhookEvent::CommentReceived,
    WebhookEvent::SocialAccountReauthRequired->value => false,
]);
```

To configure webhook events, use `NotificationConfigData`:

```php
use Softgeng\UploadPost\Data\NotificationConfigData;
use Softgeng\UploadPost\Enums\WebhookEvent;

$response = $client->configureNotifications(new NotificationConfigData(
    channels: ['webhook' => true],
    webhook_url: 'https://example.com/upload-post/webhook',
    webhook_events: [
        WebhookEvent::UploadCompleted->value => true,
        WebhookEvent::SocialAccountConnected->value => true,
    ],
));
```

Telegram alerts use the same call: pass `channels: ['telegram' => true]` and `telegram_chat_id`. A channel you leave out of `channels` keeps its current setting.

`sendTestNotification()` sends a test delivery to the configured channels. `rotateWebhookSecret()` replaces the signing secret right away and returns the new `webhook_secret`, so deploy it on your receiver first.

### Per-profile webhooks

A profile webhook sends one profile's events to its own URL, in addition to the account webhook, and is signed with the same account secret:

```php
$client->configureProfileWebhook('acme', 'https://acme.example.com/upload-post');                  // every event
$client->configureProfileWebhook('acme', 'https://acme.example.com/upload-post', [WebhookEvent::UploadCompleted]);
$client->configureProfileWebhook('acme', 'https://acme.example.com/upload-post', null);            // reset the event filter

$webhook = $client->getProfileWebhook('acme'); // profile_username, webhook_url, webhook_events
$client->deleteProfileWebhook('acme');
```

### Delivery log and redelivery

Upload-Post keeps webhook deliveries for 7 days. Filter them with `WebhookDeliveriesQueryData` (`event`, `status`, `request_id`, `job_id`, `profile_username`, `subscription_id`, `limit`, `page`, `include_payload`) and send one again with `redeliverWebhook()`:

```php
use Softgeng\UploadPost\Data\WebhookDeliveriesQueryData;
use Softgeng\UploadPost\Enums\WebhookDeliveryStatus;

$failed = $client->listWebhookDeliveries(new WebhookDeliveriesQueryData(
    status: WebhookDeliveryStatus::Failed,
    include_payload: true,
));

foreach ($failed->deliveries as $delivery) {
    $retry = $client->redeliverWebhook($delivery->delivery_id);
    // $retry->delivery->status and ->attempts tell whether your endpoint accepted it.
}

$delivery = $client->getWebhookDelivery('3f1c9a0e5b2d4c7f8a6e1b0d9c8f7a6e')->delivery;
```

### Verifying webhook signatures

Upload-Post signs each delivery with `HMAC_SHA256(webhook_secret, "<timestamp>.<raw body>")`. `WebhookSignature::verify()` checks the `X-Upload-Post-Signature` header against the raw request body, rejects timestamps more than 5 minutes away, and compares in constant time:

```php
use Softgeng\UploadPost\Support\WebhookSignature;

$valid = WebhookSignature::verify(
    config('services.upload_post.webhook_secret'),
    $request->getContent(),
    $request->header('X-Upload-Post-Signature'),
    $request->header('X-Upload-Post-Timestamp'),
);

abort_unless($valid, 401);
```

Deduplicate retries with the `X-Upload-Post-Delivery` header, which stays the same on every attempt.

## Account and Billing

`getCurrentUser()` returns the account behind the API key: `email`, `plan` (`AccountPlan`, capitalised as this endpoint sends it), the `api_usage` and `analyze_shorts` windows (`used`, `limit`, `remaining`, `resets_at`), `preferences` and `auto_upgrade_enabled`.

`getAutoUpgrade()` reports whether auto-upgrade is on and eligible, the `current` step, the `next_step` with its `price`, and the `history` of automatic steps. `updateAutoUpgrade(true)` turns it on: every profile created beyond the plan's limit then charges the card for the next step without asking again.

```php
$upgrade = $client->getAutoUpgrade();

if ($upgrade->eligible && ! $upgrade->enabled) {
    echo $upgrade->next_step?->price?->amount; // full recurring price of the next step
}
```

## Response Objects

Client methods return typed response DTOs instead of plain arrays. The DTO properties use the exact field names returned by the Upload-Post API, and the original payload is still available when you need it:

```php
$response = $client->uploadVideo($data);

$requestId = $response->request_id;
$jobId = $response->job_id;
$raw = $response->toArray();
$status = $response->get('status');
```

List-style responses expose API-specific shaped collections such as `history`, `media`, `comments`, `profiles`, or `scheduled_posts`. Each item retains its provider payload in `raw`:

```php
$history = $client->getHistory();

foreach ($history->history as $post) {
    echo $post->platform;
    echo $post->post_url;
    $providerFields = $post->raw;
}
```

The endpoint response wrappers live in `Softgeng\UploadPost\Data\Responses`; their reusable item/value DTOs live in `Softgeng\UploadPost\Data`. These include `PlatformUploadResult`, `CommentData`, `MediaData`, `HistoryItemData`, `ScheduledPostData`, `UserProfileData`, `FacebookPageData`, `LinkedInPageData`, `QueueSettingsData`, and `QueuePreviewSlotData`. `PlatformUploadResult` exposes publish outcome fields including `url` (upload results), `post_url` (status results), `skipped`, `skip_reason`, `failure_stage`, `thumbnail_set`, `thumbnail_error`, `thumbnail_pending`, `restriction_reason`, `restricted_until`, `retry_after_seconds`, `fallback_to_inbox` with its `note`, media-processing metadata, first-comment status, YouTube `subtitles` and `playlists` outcomes, and Facebook `collaborators`; upload responses expose typed usage limits. History responses expose `in_progress`, history items preserve mixed-type `dashboard` values and expose `external_id`/`fallback_to_inbox`, and scheduled responses expose pagination metadata plus item preview, source, platform-content, and timezone fields. Comment pagination is `CommentsPaginationData` (`next_cursor`, `has_next`) and media pagination is `MediaPaginationData` (`limit`, `next_cursor`, `has_more`). Instagram carousels list their items in `MediaData::$children`. This keeps documented fields discoverable while preserving `raw` for fields that vary by platform or evolve over time.

An original failure stays failed even after a successful retry. Check `$result->retried_in?->success` before resubmitting. `$status->retries` lists the attempts and their platform results. For TikTok, read `platform_post_id` and `post_id_resolved_late` on status and history items separately from the initial upload's `post_id`.

`$profile->display_name` labels the profile. Use `$profile->social_accounts->instagram?->reauth_required` to check whether the account needs reconnection. Use `username` for the account identifier and `handle` for its public name.

Read platforms as nullable properties: `$analytics->instagram?->followers`, `$postAnalytics->platforms->youtube?->post_url`, or `$metrics->facebook?->available_metrics`. All four containers support `foreach` over returned SDK platforms, skipping missing entries and disconnected placeholders. The original response, including unknown platforms, remains available through `toArray()`.

`getAnalytics()` returns a `ProfileAnalyticsData` object per platform. Check for an explicit failure: a successful platform can omit `success`. Missing counts are `null`; a reported zero stays zero.

```php
foreach ($analytics as $platform => $metrics) {
    if ($metrics->success === false) {
        $errors[$platform] = $metrics->error ?? $metrics->message;
        continue;
    }

    $followers[$platform] = $metrics->followers;
    foreach ($metrics->reach_timeseries as $point) {
        $series[$platform][$point->date] = $point->value;
    }
}
```

Demographics map each segment to a count, for example `$metrics->follower_demographics?->country['NG'] ?? null`. Post analytics type `post_metrics` as `PostMetricsData`, including the TikTok `retention`, `impression_sources` and `audience_types` lists, and both profile snapshots as `ProfileMetricsData`. `getAudience()` exposes `$audience->range?->start_date`, `$audience->audience?->countries[0]->percentage`, hourly activity, daily follower records, `$audience->profile_actions?->bio_link_clicks` and `$audience->benchmark?->average_engagement_rate`; pass a `BenchmarkCategory` to request the benchmark. When the daily X allowance is used up, X post analytics, comments and media carry `from_snapshot`, `as_of`, `notice` and `live_limit_reason` (`LiveLimitReason`). Use `toArray()` for the original response.

Current response types:

| Method | Response type | Common fields |
| --- | --- | --- |
| `uploadVideo()`, `uploadPhotos()`, `uploadText()`, `uploadDocument()` | `UploadResponse` | `success`, `message`, `request_id`, `total_platforms`, `job_id`, `scheduled_date`, `queue_slot`, `results` (keyed by platform), `usage`, and the approval fields `pending_approval`, `approval_id`, `approval_status` (`UploadStatus`), `queued` |
| `getStatus()`, `getJobStatus()` | `StatusResponse` | `request_id`, `job_id`, `external_id`, `status` (`UploadStatus`), `completed`, `total`, `results` (a list), `last_update`, `message`, `approval_id`, `retries` |
| `getHistory()` | `HistoryResponse` | `history`, `in_progress`, `total`, `page`, `limit` |
| `getAnalytics()` | `AnalyticsResponse` | One `ProfileAnalyticsData` property per platform (`tiktok`, `instagram`, `youtube`, `linkedin`, `facebook`, `threads`, `x`) |
| `getPostAnalytics()`, `getPostAnalyticsByPlatformId()` | `PostAnalyticsResponse` | `success`, `post`, `platforms` |
| `getCachedPostAnalytics()` | `CachedPostAnalyticsResponse` | `success`, `profile_username`, `platform`, `since`, `until`, `source`, `posts` (each with `captured_at` and `metrics` as `PostMetricsData`), `limit`, `next_cursor`, `has_more`, `cached_posts_in_range`, `published_posts_in_range` |
| `getPlatformMetrics()` | `PlatformMetricsResponse` | One property per platform, each with `primary_impressions_field`, `available_metrics`, `metric_labels` |
| `getTotalImpressions()` | `TotalImpressionsResponse` | `success`, `profile_username`, `start_date`, `end_date`, `total_impressions`, `metrics` (`ProfileMetricsData`), `per_platform`, `per_day`, `platforms_filter` |
| `getTikTokTrendingMusic()` | `TikTokTrendingMusicResponse` | `success`, `genre`, `country_code`, `date_range` (`TikTokMusicDateRange`), `tracks` |
| `searchTikTokMusic()` | `TikTokMusicSearchResponse` | `success`, `query`, `genre`, `country_code`, `date_range`, `limit`, `total`, `tracks`, `catalog` |
| `getTikTokLocations()` | `TikTokLocationsResponse` | `success`, `query`, and typed location results |
| `getTikTokPublishingSettings()` | `TikTokPublishingSettingsResponse` | Account privacy options (`TikTokPrivacyLevel`), duration limit, and comment/duet/stitch restrictions |
| `getInstagramPublishingLimit()` | `InstagramPublishingLimitResponse` | Quota usage, remaining posts, reset window, and cache metadata |
| `getThreadsPublishingLimit()` | `ThreadsPublishingLimitResponse` | Post, reply, delete and location search quota windows |
| `getAudience()` | `AudienceResponse` | Audience demographics, activity, follower history, profile actions, and benchmarks |
| `getMedia()` | `MediaResponse` | `success`, `media`, `pagination`, X `from_snapshot`, `as_of`, `notice`, `live_limit_reason` |
| `listScheduled()` | `ScheduledPostsResponse` | `scheduled_posts`, `total`, `limit`, `offset` |
| `getScheduled()` | `ScheduledPostDetailsResponse` | `job_id`, `post_type`, `platforms`, `scheduled_date`, `form`, `media_urls`, `kept_files`, `editable`, `not_editable_reason` |
| `getScheduledThumbnail()` | `ScheduledThumbnailResponse` | `job_id`, `thumbnail_url`, `retry_after` |
| `editScheduled()` | `ScheduledPostResponse` | `success`, `job_id`, `scheduled_date`, `title`, `caption` |
| `cancelScheduled()` | `CancelScheduledPostResponse` | `success`, `message`, `credits_refunded` |
| `getQueueSettings()`, `updateQueueSettings()` | `QueueSettingsResponse` | `success`, `configured`, `queue_settings` (`timezone`, `slots`, `days_of_week`, `max_posts_per_slot`, `full_slots`, `slots_mode` (`QueueSlotsMode`), `effective_slots`, `auto_slots`, `auto_slots_info`, `auto_platforms`) |
| `getQueuePreview()` | `QueuePreviewResponse` | `success`, `timezone`, `max_posts_per_slot`, `slots_mode`, `slots`, `next_available`; each slot exposes `scheduled_posts` and the legacy `scheduled_post` when present |
| `markQueueSlotFull()`, `unmarkQueueSlotFull()` | `QueueSlotFullResponse` | `success`, `message`, `full_slots` |
| `getNextAvailableSlot()` | `QueueNextSlotResponse` | `success`, `next_slot` (`datetime_utc`, `datetime_local`, `timezone`; null when no slot is free), `message` |
| `createComment()` | `CreateCommentResponse` | `success`, `id`, `message`, `platform`, `result`, `warnings` |
| `deleteComment()` | `DeleteCommentResponse` | `success`, `message`, `platform`, `deleted_id` |
| `actOnComment()` | `CommentActionResponse` | `success`, `platform`, `action` (`CommentAction`), `comment_id` |
| `editPost()` | `EditPostResponse` | `success`, `message`, `platform`, `post_id`, X `previous_post_id` and `edit_history_post_ids`, `url`, `updated`, YouTube `updated_fields`, `changes`, `snippet`, `status`, `localizations` and `not_applied`, `warnings` |
| `unpublishPost()` | `UnpublishPostResponse` | `success`, `message`, `platform`, `deleted_id` |
| `retryPost()` | `RetryPostResponse` | `success`, `message`, new `request_id` and `job_id`, `cloned_from`, `retried_platforms`, `skipped_platforms` |
| `repost()` | `RepostResponse` | `success`, `message`, `platform`, `post_id`, `url`, LinkedIn `parent_post_id` and `author`, `reposted`, `repost_id` |
| `actOnPost()` | `PostActionResponse` | `success`, `platform`, `action` (`PostAction`), `post_id`, `bookmarked` |
| `deleteUser()`, `disconnectSocialAccount()`, `clearFacebookPage()`, `clearLinkedInPage()` | `MessageResponse` | `success`, `message` |
| `selectFacebookPage()` | `FacebookPagePinResponse` | `success`, `facebook_page_id`, `facebook_page_name` |
| `selectLinkedInPage()` | `LinkedInPagePinResponse` | `success`, `linkedin_page_id`, `linkedin_page_name` |
| `listUsers()` | `UserProfilesResponse` | `success`, `profiles` (`username`, `display_name`, `created_at`, `social_accounts`), `limit`, `plan` (`UserPlan`) |
| `getUser()`, `renameUser()` | `UserResponse` | `success`, `profile` |
| `createUser()` | `CreateUserResponse` | `success`, `profile`, `auto_upgrade` (when creation moved the plan up; `from` and `to` use `AccountPlan` and `PlanAddon`) |
| `validateJwt()` | `ValidateJwtResponse` | `success`, `profile` (`username`, `social_accounts`, `ui_labels`, `client_approval`) |
| `generateJwt()` | `JwtResponse` | `success`, `access_url`, `duration`, `settings_preserved` |
| `configureNotifications()`, `configureWebhook()`, `getNotificationConfig()`, `deleteNotificationConfig()` | `NotificationConfigResponse` | `success`, `notifications` (`channels`, `webhook_url`, `webhook_secret`, `webhook_events`) |
| `getUserPreferences()`, `updateUserPreferences()` | `UserPreferencesResponse` | `success`, `preferences->weekStartDay` (`WeekStartDay`) |
| `sendTestNotification()`, `deleteProfileWebhook()` | `MessageResponse` | `success`, `message` |
| `rotateWebhookSecret()` | `WebhookSecretResponse` | `success`, `webhook_secret` |
| `getProfileWebhook()`, `configureProfileWebhook()` | `ProfileWebhookResponse` | `success`, `profile_username`, `webhook_url`, `webhook_events` (null for every event) |
| `listWebhookDeliveries()` | `WebhookDeliveriesResponse` | `success`, `page`, `limit`, `total`, `has_more`, `retention_days`, `deliveries` (`WebhookDeliveryData`) |
| `getWebhookDelivery()`, `redeliverWebhook()` | `WebhookDeliveryResponse` | `success`, `delivery` (`delivery_id`, `event`, `status`, `target`, `attempts`, `payload`, ...) |
| `getCurrentUser()` | `CurrentUserResponse` | `success`, `message`, `email`, `plan` (`AccountPlan`), `api_usage`, `analyze_shorts`, `preferences`, `auto_upgrade_enabled` |
| `getAutoUpgrade()`, `updateAutoUpgrade()` | `AutoUpgradeResponse` | `success`, `enabled`, `eligible`, `ineligible_reason`, `current`, `next_step` (with `price`), `history` (with `at`) |
| `getPostComments()` | `CommentsResponse` | `success`, `comments`, `pagination`, `partial`, `warning`, X `source`, `from_snapshot`, `as_of`, `notice`, `live_limit_reason` |
| `getFacebookPages()` | `FacebookPagesResponse` | `success`, `pages` (`FacebookPageData`), `page_pin_required` |
| `getFacebookPage()` | `FacebookPageSelectionResponse` | `success`, `pages`, `selected_page_id`, `selected_page_name` |
| `getLinkedInPages()` | `LinkedInPagesResponse` | `success`, `pages` (`LinkedInPageData`), `page_pin_required` |
| `getLinkedInPage()` | `LinkedInPageSelectionResponse` | `success`, `pages`, `selected_page_id`, `selected_page_name` |
| `setYouTubeThumbnail()` | `YouTubeThumbnailResponse` | `success`, `video_id`, `pending`, `message`, `width`, `height`, `thumbnails` (`default`, `high`) |

Every response keeps the full API payload in `raw`, readable through `get()` and `toArray()`.

## Laravel Usage

Publish config:

```bash
php artisan vendor:publish --tag=upload-post-config
```

Add your key:

```env
UPLOAD_POST_API_KEY=your-api-key
```

Inject the client:

```php
use Softgeng\UploadPost\UploadPostClient;

public function store(UploadPostClient $uploadPost)
{
    $status = $uploadPost->getStatus('request-id');
}
```

Or use the facade:

```php
use Softgeng\UploadPost\Laravel\Facades\UploadPost;

$status = UploadPost::getStatus('request-id');
```

## Testing

Use the built-in fake to test code that calls Upload-Post without sending real API requests.

Plain PHP:

```php
use Softgeng\UploadPost\UploadPostClient;

$fake = UploadPostClient::fake([
    '/uploadposts/status*' => [
        'request_id' => 'req_123',
        'status' => 'completed',
    ],
]);

$status = $fake->client()->getStatus('req_123');

$fake->assertSent('/uploadposts/status', 'GET');
```

Laravel facade:

```php
use Softgeng\UploadPost\Laravel\Facades\UploadPost;

$fake = UploadPost::fake([
    '/upload_text' => [
        'request_id' => 'req_123',
        'status' => 'queued',
    ],
]);

UploadPost::uploadText($data);

$fake->assertSent('/upload_text', 'POST');
```

Custom status codes can be faked with `UploadPostFake::response()`:

```php
use Softgeng\UploadPost\Testing\UploadPostFake;
use Softgeng\UploadPost\UploadPostClient;

$fake = UploadPostClient::fake([
    '/upload_text' => UploadPostFake::response(['message' => 'Invalid payload'], 422),
]);
```

Fake response keys can be full URLs, endpoint paths like `/upload_text`, endpoint patterns like `/uploadposts/status*`, or `*` for a catch-all response.

## Design Notes

- Request DTOs use the Upload-Post API field names directly.
- Response DTOs expose properties named exactly like the API response fields, such as `weekStartDay` and `vanityName`.
- Enums are used for platform and known option values.
- `GenerateJwtData::$language` takes a `JwtLanguage` case or any other language code as a string, so languages Upload-Post adds later work without an SDK release. `$connect_theme` takes `ConnectTheme` values. It also takes `client_approval`, `preserve_settings` and `revoke_previous_links`.
- Core SDK uses the standalone Illuminate HTTP client (`illuminate/http`) for retries, timeouts, testing fakes, JSON helpers, and multipart requests.
- Automatic transport retries apply to read requests and uploads with an idempotency key; JSON mutations are sent once so callers can decide how to reconcile and retry ambiguous outcomes.
- It works in plain PHP without a Laravel application; Laravel support is optional and lives in the service provider/facade.

## Development

Install dependencies:

```bash
composer install
```

Run the static checks (Rector dry run, Pint and PHPStan):

```bash
composer codecheck
```

Tests must also pass with 100% line coverage, which CI enforces:

```bash
composer test:coverage
```

Individual checks:

```bash
composer test
composer test:coverage
composer analyse
composer test:lint
composer test:refactor
```

Apply formatter or Rector changes intentionally:

```bash
composer lint
composer refactor
```
