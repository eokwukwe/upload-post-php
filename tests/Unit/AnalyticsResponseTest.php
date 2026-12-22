<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\Responses\AnalyticsResponse;
use Softgeng\UploadPost\Data\Responses\AudienceResponse;
use Softgeng\UploadPost\Data\Responses\PlatformMetricsResponse;
use Softgeng\UploadPost\Data\Responses\PostAnalyticsResponse;
use Softgeng\UploadPost\Data\UserProfileData;
use Softgeng\UploadPost\Enums\Platform;

test('platform properties and iteration cover exactly the supported response entries', function (): void {
    $names = array_column(Platform::cases(), 'value');
    $raw = array_fill_keys($names, ['future' => true]) + ['unknown' => ['views' => 5]];
    $profile = AnalyticsResponse::fromArray($raw);
    $containers = [
        $profile->data,
        PostAnalyticsResponse::fromArray(['platforms' => $raw])->platforms,
        PlatformMetricsResponse::fromArray($raw)->platforms,
        UserProfileData::fromArray(['social_accounts' => $raw])->social_accounts,
    ];
    foreach ($containers as $container) {
        expect(array_keys(iterator_to_array($container)))->toEqualCanonicalizing($names);
        foreach ($container as $name => $entry) {
            expect($entry)->toBe($container->{$name});
        }
    }

    $partial = AnalyticsResponse::fromArray(['x' => ['success' => false], 'facebook' => null]);
    expect($profile->toArray())->toBe($raw)
        ->and($partial->data->instagram)->toBeNull()
        ->and(iterator_to_array($partial->data))->toBe(['x' => $partial->data->x]);
});

test('profile analytics preserve independent errors, missing counts and zero values', function (): void {
    $raw = ['data' => [
        'facebook' => ['success' => false, 'needs_reconnect' => true, 'error' => 'Session expired'],
        'youtube' => ['views' => '0', 'average_view_duration_seconds' => 3.25, 'future' => 42],
        'instagram' => [
            'profileViews' => 7,
            'reach_timeseries' => [null, ['date' => '2026-08-01', 'value' => 0]],
            'follower_demographics' => ['country' => ['NG' => 25]],
            'engaged_audience_demographics' => ['city' => ['Lagos' => 3]],
            'available_metrics' => ['reach'], 'metric_labels' => ['reach' => 'Reach'],
        ],
    ]];
    $response = AnalyticsResponse::fromArray($raw);
    $data = $response->data;
    expect($data->facebook->success)->toBeFalse()
        ->and($data->facebook->needs_reconnect)->toBeTrue()
        ->and($data->facebook->error)->toBe('Session expired')
        ->and($data->youtube->success)->toBeNull()
        ->and($data->youtube->views)->toBe(0)
        ->and($data->youtube->likes)->toBeNull()
        ->and($data->youtube->average_view_duration_seconds)->toBe(3.25)
        ->and($data->youtube->get('future'))->toBe(42);

    $instagram = $data->instagram;
    expect($instagram->profileViews)->toBe(7)
        ->and($instagram->reach_timeseries[0]->value)->toBe(0)
        ->and($instagram->reach_timeseries[0]->date)->toBe('2026-08-01')
        ->and($instagram->follower_demographics->country)->toBe(['NG' => 25])
        ->and($instagram->engaged_audience_demographics->city)->toBe(['Lagos' => 3])
        ->and($instagram->available_metrics)->toBe(['reach'])
        ->and($instagram->metric_labels)->toBe(['reach' => 'Reach'])
        ->and($response->toArray())->toBe($raw);
});

test('audience records preserve hourly activity, follower changes and fractional benchmarks', function (): void {
    $raw = [
        'activity_by_hour' => [['hour' => '0', 'followers_online' => 0]],
        'followers_daily' => [['date' => '2026-08-02', 'total' => 100, 'new' => 4, 'lost' => 2]],
        'benchmark' => ['category' => 'GAMING', 'average_engagement_rate' => 0.0144],
    ];
    $response = AudienceResponse::fromArray($raw);
    $day = $response->followers_daily[0];
    expect($response->activity_by_hour[0]->followers_online)->toBe(0)
        ->and([$day->date, $day->total, $day->new, $day->lost])->toBe(['2026-08-02', 100, 4, 2])
        ->and($response->benchmark->category)->toBe('GAMING')
        ->and($response->benchmark->average_engagement_rate)->toBe(0.0144)
        ->and($response->benchmark->average_likes)->toBeNull()
        ->and($response->toArray())->toBe($raw);
});
