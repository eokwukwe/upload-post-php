<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\Responses\AnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\AudienceResponse;
use Softgeng\UploadPost\Data\Responses\PlatformMetricsResponse;
use Softgeng\UploadPost\Data\Responses\PostAnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\TotalImpressionsResponse;
use Softgeng\UploadPost\Data\UserProfileData;
use Softgeng\UploadPost\Enums\BenchmarkCategory;
use Softgeng\UploadPost\Enums\LiveLimitReason;
use Softgeng\UploadPost\Enums\MetricType;
use Softgeng\UploadPost\Enums\Platform;

test('platform properties and iteration cover exactly the supported response entries', function (): void {
    $names = array_column(Platform::cases(), 'value');
    $raw = array_fill_keys($names, ['future' => true]) + ['unknown' => ['views' => 5]];
    $containers = [
        AnalyticsResponse::fromArray($raw),
        PostAnalyticsResponse::fromArray(['platforms' => $raw])->platforms,
        PlatformMetricsResponse::fromArray($raw),
        UserProfileData::fromArray(['social_accounts' => $raw])->social_accounts,
    ];
    foreach ($containers as $container) {
        expect(array_keys(iterator_to_array($container)))->toBe($names);
        foreach ($container as $name => $entry) {
            expect($entry)->toBe($container->{$name});
        }
    }

    $partial = AnalyticsResponse::fromArray(['x' => ['success' => false], 'facebook' => null]);
    expect($containers[0]->toArray())->toBe($raw)
        ->and($partial->instagram)->toBeNull()
        ->and(iterator_to_array($partial))->toBe(['x' => $partial->x]);
});

test('profile analytics preserve independent errors, missing counts and zero values', function (): void {
    $raw = [
        'facebook' => ['success' => false, 'needs_reconnect' => true, 'error' => 'Session expired'],
        'youtube' => ['views' => '0', 'average_view_duration_seconds' => 3.25, 'metric_type' => 'views', 'future' => 42],
        'x' => ['impressions' => 900, 'from_snapshot' => true, 'as_of' => '2026-11-30T18:42:10Z', 'notice' => 'Stored data', 'live_limit_reason' => 'budget', 'metric_type' => 'score'],
        'instagram' => [
            'profileViews' => 7,
            'reach_timeseries' => [null, ['date' => '2026-08-01', 'value' => 0]],
            'follower_demographics' => ['country' => ['NG' => 25, 'GH' => '4', 'XX' => 'n/a']],
            'engaged_audience_demographics' => ['city' => ['Lagos' => 3]],
            'available_metrics' => ['reach', 7], 'metric_labels' => ['reach' => 'Reach', 'bad' => 1],
        ],
    ];
    $response = AnalyticsResponse::fromArray($raw);
    expect($response->facebook->success)->toBeFalse()
        ->and($response->facebook->needs_reconnect)->toBeTrue()
        ->and($response->facebook->error)->toBe('Session expired')
        ->and($response->youtube->success)->toBeNull()
        ->and($response->youtube->views)->toBe(0)
        ->and($response->youtube->likes)->toBeNull()
        ->and($response->youtube->average_view_duration_seconds)->toBe(3.25)
        ->and($response->youtube->metric_type)->toBe(MetricType::Views)
        ->and($response->youtube->get('future'))->toBe(42)
        ->and($response->x->from_snapshot)->toBeTrue()
        ->and([$response->x->as_of, $response->x->notice, $response->x->live_limit_reason])->toBe(['2026-11-30T18:42:10Z', 'Stored data', LiveLimitReason::Budget])
        ->and($response->x->metric_type)->toBeNull();

    $instagram = $response->instagram;
    expect($instagram->profileViews)->toBe(7)
        ->and($instagram->reach_timeseries)->toHaveCount(1)
        ->and($instagram->reach_timeseries[0]->value)->toBe(0)
        ->and($instagram->reach_timeseries[0]->date)->toBe('2026-08-01')
        ->and($instagram->impressions_timeseries)->toBe([])
        ->and($instagram->follower_demographics->country)->toBe(['NG' => 25, 'GH' => 4])
        ->and($instagram->engaged_audience_demographics->city)->toBe(['Lagos' => 3])
        ->and($instagram->available_metrics)->toBe(['reach'])
        ->and($instagram->metric_labels)->toBe(['reach' => 'Reach'])
        ->and($response->toArray())->toBe($raw);
});

test('total impressions type custom metrics and keep breakdowns', function (): void {
    $raw = [
        'success' => true,
        'metrics' => ['likes' => 4520, 'comments' => '312', 'profileViews' => 0],
        'per_platform' => ['likes' => ['instagram' => 2100]],
        'platforms_filter' => ['youtube', 3],
    ];
    $response = TotalImpressionsResponse::fromArray($raw);

    expect($response->total_impressions)->toBeNull()
        ->and($response->metrics->likes)->toBe(4520)
        ->and($response->metrics->comments)->toBe(312)
        ->and($response->metrics->profileViews)->toBe(0)
        ->and($response->metrics->shares)->toBeNull()
        ->and($response->per_platform)->toBe(['likes' => ['instagram' => 2100]])
        ->and($response->platforms_filter)->toBe(['youtube'])
        ->and(TotalImpressionsResponse::fromArray(['total_impressions' => 8523])->metrics)->toBeNull();
});

test('post analytics type TikTok breakdowns, profile snapshots and X stored data', function (): void {
    $response = PostAnalyticsResponse::fromArray([
        'post' => ['source' => 'organic'],
        'platforms' => [
            'tiktok' => [
                'original_publish_id' => 'v_pub_1',
                'media_size_bytes' => '1048576',
                'post_metrics' => [
                    'views' => 40218,
                    'full_video_watched_rate' => 0.184,
                    'total_time_watched' => 297613,
                    'is_ai_generated' => false,
                    'retention' => [['second' => '1', 'percentage' => 0.75], 'bad'],
                    'impression_sources' => [['impression_source' => 'For You', 'percentage' => 0.977]],
                    'audience_types' => [['audience_type' => 'New viewers', 'percentage' => 0.881]],
                    'engagement_likes' => [['second' => '10', 'percentage' => 0.31]],
                    'audience' => ['countries' => [['country' => 'US', 'percentage' => 0.5]]],
                ],
                'profile_snapshot_at_post_date' => ['followers' => 800, 'impressions' => 12000],
                'profile_snapshot_latest' => ['followers' => 950],
            ],
            'instagram' => [
                'post_metrics' => [
                    'crossposted_views' => 21400,
                    'facebook_views' => null,
                    'reels_skip_rate' => 21.5,
                    'profile_activity_breakdown' => ['bio_link_clicked' => 21, 'call' => 4],
                ],
            ],
            'x' => [
                'post_metrics' => ['impressions' => 4820, 'bookmarks' => 14, 'quotes' => 3],
                'served_from' => 'snapshot',
                'from_snapshot' => true,
                'as_of' => '2026-11-30T18:42:10Z',
                'next_refresh_at' => '2026-12-02T00:00:00Z',
                'notice' => 'Daily live X data budget reached',
                'live_limit_reason' => 'budget',
                'quota_exceeded' => false,
            ],
        ],
    ]);
    $tiktok = $response->platforms->tiktok;
    $metrics = $tiktok->post_metrics;
    $instagram = $response->platforms->instagram->post_metrics;
    $x = $response->platforms->x;

    expect($tiktok->original_publish_id)->toBe('v_pub_1')
        ->and($tiktok->media_size_bytes)->toBe(1048576)
        ->and($metrics->views)->toBe(40218)
        ->and($metrics->full_video_watched_rate)->toBe(0.184)
        ->and($metrics->total_time_watched)->toBe(297613.0)
        ->and($metrics->is_ai_generated)->toBeFalse()
        ->and($metrics->likes)->toBeNull()
        ->and($metrics->retention)->toHaveCount(1)
        ->and([$metrics->retention[0]->second, $metrics->retention[0]->percentage])->toBe(['1', 0.75])
        ->and($metrics->impression_sources[0]->impression_source)->toBe('For You')
        ->and($metrics->audience_types[0]->audience_type)->toBe('New viewers')
        ->and($metrics->engagement_likes[0]->second)->toBe('10')
        ->and($metrics->audience)->toBe(['countries' => [['country' => 'US', 'percentage' => 0.5]]])
        ->and($tiktok->profile_snapshot_at_post_date->impressions)->toBe(12000)
        ->and($tiktok->profile_snapshot_latest->followers)->toBe(950)
        ->and($tiktok->profile_snapshot_latest->impressions)->toBeNull()
        ->and($instagram->crossposted_views)->toBe(21400)
        ->and($instagram->facebook_views)->toBeNull()
        ->and($instagram->reels_skip_rate)->toBe(21.5)
        ->and($instagram->profile_activity_breakdown)->toBe(['bio_link_clicked' => 21, 'call' => 4])
        ->and($instagram->retention)->toBe([])
        ->and([$x->post_metrics->bookmarks, $x->post_metrics->quotes])->toBe([14, 3])
        ->and($x->served_from)->toBe('snapshot')
        ->and($x->from_snapshot)->toBeTrue()
        ->and($x->as_of)->toBe('2026-11-30T18:42:10Z')
        ->and($x->next_refresh_at)->toBe('2026-12-02T00:00:00Z')
        ->and($x->notice)->toBe('Daily live X data budget reached')
        ->and($x->live_limit_reason)->toBe(LiveLimitReason::Budget)
        ->and($x->quota_exceeded)->toBeFalse()
        ->and($response->platforms->youtube)->toBeNull();
});

test('audience records preserve hourly activity, follower changes and fractional benchmarks', function (): void {
    $raw = [
        'audience' => [
            'countries' => [['country' => 'ES', 'percentage' => 0.588]],
            'cities' => [['city' => 'Madrid', 'percentage' => 0.121]],
            'ages' => [['age' => '18-24', 'percentage' => 0.372], 'bad'],
            'genders' => [['gender' => 'female', 'percentage' => 0.624]],
        ],
        'activity_by_hour' => [['hour' => '0', 'followers_online' => 0]],
        'followers_daily' => [['date' => '2026-08-02', 'total' => 100, 'new' => 4, 'lost' => 2]],
        'profile_actions' => ['bio_link_clicks' => 318, 'address_clicks' => null, 'email_clicks' => 0],
        'benchmark_categories' => ['GAMING', 'NOT_A_CATEGORY', 'SOFTWARE_AND_APPS'],
        'benchmark' => ['category' => 'GAMING', 'average_engagement_rate' => 0.0144],
    ];
    $response = AudienceResponse::fromArray($raw);
    $audience = $response->audience;
    $day = $response->followers_daily[0];
    expect([$audience->countries[0]->country, $audience->countries[0]->percentage])->toBe(['ES', 0.588])
        ->and($audience->cities[0]->city)->toBe('Madrid')
        ->and($audience->ages)->toHaveCount(1)
        ->and($audience->ages[0]->age)->toBe('18-24')
        ->and($audience->genders[0]->gender)->toBe('female')
        ->and($response->activity_by_hour[0]->followers_online)->toBe(0)
        ->and([$day->date, $day->total, $day->new, $day->lost])->toBe(['2026-08-02', 100, 4, 2])
        ->and($response->profile_actions->bio_link_clicks)->toBe(318)
        ->and($response->profile_actions->address_clicks)->toBeNull()
        ->and($response->profile_actions->email_clicks)->toBe(0)
        ->and($response->profile_actions->lead_submissions)->toBeNull()
        ->and($response->benchmark_categories)->toBe([BenchmarkCategory::Gaming, BenchmarkCategory::SoftwareAndApps])
        ->and($response->benchmark->category)->toBe(BenchmarkCategory::Gaming)
        ->and($response->benchmark->average_engagement_rate)->toBe(0.0144)
        ->and($response->benchmark->average_likes)->toBeNull()
        ->and($response->toArray())->toBe($raw)
        ->and(AudienceResponse::fromArray([])->profile_actions)->toBeNull();
});
