<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\Responses\CancelScheduledPostResponse;
use Softgeng\UploadPost\Data\Responses\CreateUserResponse;
use Softgeng\UploadPost\Data\Responses\HistoryResponse;
use Softgeng\UploadPost\Data\Responses\QueueSettingsResponse;
use Softgeng\UploadPost\Data\Responses\ScheduledPostsResponse;
use Softgeng\UploadPost\Data\Responses\StatusResponse;
use Softgeng\UploadPost\Data\Responses\UploadResponse;
use Softgeng\UploadPost\Data\Responses\ValidateJwtResponse;
use Softgeng\UploadPost\Data\Responses\YouTubeThumbnailResponse;
use Softgeng\UploadPost\Enums\AutoUpgradePlan;
use Softgeng\UploadPost\Enums\HistoryMediaType;
use Softgeng\UploadPost\Enums\PlanAddon;
use Softgeng\UploadPost\Enums\ScheduledPostType;
use Softgeng\UploadPost\Enums\UploadStatus;

test('uploads expose approval state and documented per-platform result details', function (): void {
    $upload = UploadResponse::fromArray([
        'success' => true, 'pending_approval' => true, 'approval_id' => '9f2c', 'approval_status' => 'pending_approval',
        'job_id' => null, 'queued' => true,
        'results' => [
            'youtube' => [
                'success' => true, 'thumbnail_pending' => true, 'thumbnail_note' => 'Set when processing finishes',
                'subtitles' => [['language' => 'en', 'success' => true, 'caption_id' => 'cap-1'], 'bad', ['language' => 'xx', 'success' => false, 'error' => 'Rejected']],
                'playlists' => [['success' => true, 'playlist_id' => 'PL1', 'playlist_item_id' => 'item-1'], ['success' => false, 'playlist_id' => 'PL2', 'error' => 'Not owned']],
            ],
            'facebook' => ['success' => true, 'collaborators' => ['invited' => ['111'], 'failed' => [['id' => '222']]]],
            'tiktok' => ['success' => true, 'fallback_to_inbox' => true, 'note' => 'Video sent to your TikTok inbox', 'first_comment_posted' => true, 'first_comment_posted_late' => true],
        ],
    ]);
    $youtube = $upload->results->youtube;

    expect($upload->pending_approval)->toBeTrue()
        ->and($upload->approval_id)->toBe('9f2c')
        ->and($upload->approval_status)->toBe(UploadStatus::PendingApproval)
        ->and(UploadResponse::fromArray(['approval_status' => 'unknown'])->approval_status)->toBeNull()
        ->and($upload->job_id)->toBeNull()
        ->and($upload->queued)->toBeTrue()
        ->and($youtube?->thumbnail_pending)->toBeTrue()
        ->and($youtube?->thumbnail_note)->toBe('Set when processing finishes')
        ->and(array_map(static fn (Softgeng\UploadPost\Data\YouTubeSubtitleResultData $track): ?string => $track->language, $youtube->subtitles))->toBe(['en', 'xx'])
        ->and($youtube->subtitles[0]->caption_id)->toBe('cap-1')
        ->and($youtube->subtitles[1]->success)->toBeFalse()
        ->and($youtube->subtitles[1]->error)->toBe('Rejected')
        ->and($youtube->playlists[0]->playlist_item_id)->toBe('item-1')
        ->and($youtube->playlists[1]->playlist_id)->toBe('PL2')
        ->and($youtube->playlists[1]->error)->toBe('Not owned')
        ->and($upload->results->facebook?->collaborators?->invited)->toBe(['111'])
        ->and($upload->results->facebook?->collaborators?->failed)->toBe([['id' => '222']])
        ->and($upload->results->tiktok?->note)->toBe('Video sent to your TikTok inbox')
        ->and($upload->results->tiktok?->first_comment_posted_late)->toBeTrue()
        ->and($upload->results->tiktok?->collaborators)->toBeNull();
});

test('status, history, schedules and thumbnails use documented enums and nested shapes', function (): void {
    $history = HistoryResponse::fromArray(['history' => [
        ['media_type' => 'photo', 'first_comment_posted' => true, 'first_comment_posted_late' => false],
        ['media_type' => 'carousel'],
    ]]);
    $scheduled = ScheduledPostsResponse::fromArray(['scheduled_posts' => [[
        'post_type' => 'unknown', 'thumbnail_on_demand' => true,
        'platform_content' => ['tiktok' => ['title' => 'TikTok title', 'caption' => 'TikTok caption'], 'x' => 'invalid', 0 => ['title' => 'no key']],
    ]]]);
    $pending = YouTubeThumbnailResponse::fromArray(['success' => true, 'video_id' => 'v1', 'pending' => true, 'message' => 'Still processing', 'width' => 1080, 'height' => 1920]);
    $set = YouTubeThumbnailResponse::fromArray(['thumbnails' => ['high' => ['url' => 'https://i.ytimg.com/hq.jpg', 'width' => 480, 'height' => 360]]]);
    $cancel = CancelScheduledPostResponse::fromArray(['success' => true, 'message' => 'Job cancelled.', 'credits_refunded' => '2']);
    $post = $scheduled->scheduled_posts[0];

    expect(StatusResponse::fromArray(['status' => 'pending_approval'])->status)->toBe(UploadStatus::PendingApproval)
        ->and(StatusResponse::fromArray(['status' => 'done'])->status)->toBeNull()
        ->and($history->history[0]->media_type)->toBe(HistoryMediaType::Photo)
        ->and($history->history[0]->first_comment_posted)->toBeTrue()
        ->and($history->history[0]->first_comment_posted_late)->toBeFalse()
        ->and($history->history[1]->media_type)->toBeNull()
        ->and($post->post_type)->toBe(ScheduledPostType::Unknown)
        ->and($post->thumbnail_on_demand)->toBeTrue()
        ->and(array_keys($post->platform_content))->toBe(['tiktok'])
        ->and($post->platform_content['tiktok']->caption)->toBe('TikTok caption')
        ->and($pending->pending)->toBeTrue()
        ->and($pending->message)->toBe('Still processing')
        ->and($pending->thumbnails)->toBeNull()
        ->and($set->thumbnails?->high?->width)->toBe(480)
        ->and($set->thumbnails?->default)->toBeNull()
        ->and($cancel->success)->toBeTrue()
        ->and($cancel->message)->toBe('Job cancelled.')
        ->and($cancel->credits_refunded)->toBe(2);
});

test('successful retries leave the original platform failure intact', function (): void {
    $retry = ['request_id' => 'second', 'success' => true, 'post_url' => 'https://example.com/post'];
    $raw = [
        'results' => [['platform' => 'instagram', 'success' => false, 'retried_in' => $retry]],
        'retries' => [[
            'request_id' => 'second', 'retry_of_request_id' => 'first',
            'results' => [['platform' => 'instagram', 'success' => true]],
        ]],
    ];
    $status = StatusResponse::fromArray($raw);
    $result = $status->results[0];

    expect($result->success)->toBeFalse()
        ->and($result->retried_in?->success)->toBeTrue()
        ->and($result->retried_in?->post_url)->toBe($retry['post_url'])
        ->and($result->retried_in?->request_id)->toBe('second')
        ->and($status->retries[0]->request_id)->toBe('second')
        ->and($status->retries[0]->retry_of_request_id)->toBe('first')
        ->and($status->retries[0]->results[0]->platform)->toBe('instagram')
        ->and($status->retries[0]->results[0]->success)->toBeTrue()
        ->and($status->toArray())->toBe($raw);
});

test('status and history distinguish delayed platform identifiers from post IDs', function (): void {
    $post = ['platform' => 'tiktok', 'platform_post_id' => '001', 'post_id_resolved_late' => true];
    $result = StatusResponse::fromArray(['results' => [$post]])->results[0];
    $history = HistoryResponse::fromArray(['history' => [$post, ['platform_post_id' => ['a', 'b'], 'warnings' => ['pending']]]]);

    expect($result->post_id)->toBeNull()
        ->and($result->platform_post_id)->toBe('001')
        ->and($result->post_id_resolved_late)->toBeTrue()
        ->and($history->history[0]->post_id_resolved_late)->toBeTrue()
        ->and($history->history[1]->platform_post_id)->toBe(['a', 'b'])
        ->and($history->history[1]->warnings)->toBe(['pending']);
});

test('queue defaults and approval identifiers remain explicit', function (): void {
    $slot = '2026-12-23T08:00:00Z';
    expect(UploadResponse::fromArray(['queue_slot' => $slot])->queue_slot)->toBe($slot)
        ->and(QueueSettingsResponse::fromArray(['configured' => false])->configured)->toBeFalse()
        ->and(QueueSettingsResponse::fromArray([])->configured)->toBeNull()
        ->and(StatusResponse::fromArray(['approval_id' => 'review'])->approval_id)->toBe('review');
});

test('profiles separate connected accounts, placeholders and plan changes', function (): void {
    $raw = [
        'profile' => ['display_name' => 'Company', 'social_accounts' => [
            'tiktok' => ['username' => '123', 'handle' => 'brand', 'reauth_required' => false, 'capabilities' => ['music'], 'extra' => 0],
            'instagram' => '', 'facebook' => null,
        ]],
        'auto_upgrade' => [
            'from' => ['plan' => 'Basic', 'addon' => 'big'], 'to' => ['profiles_limit' => 25],
            'amount' => 4.5, 'currency' => 'usd', 'invoice_id' => 'invoice',
        ],
    ];
    $user = CreateUserResponse::fromArray($raw);
    $accounts = $user->profile->social_accounts;
    $upgrade = $user->auto_upgrade;

    expect($user->profile->display_name)->toBe('Company')
        ->and($accounts->tiktok->username)->toBe('123')
        ->and($accounts->tiktok->handle)->toBe('brand')
        ->and($accounts->tiktok->reauth_required)->toBeFalse()
        ->and($accounts->tiktok->capabilities)->toBe(['music'])
        ->and($accounts->tiktok->get('extra'))->toBe(0)
        ->and($accounts->instagram)->toBeNull()
        ->and($accounts->facebook)->toBeNull()
        ->and(iterator_to_array($accounts))->toBe(['tiktok' => $accounts->tiktok])
        ->and($upgrade->from->plan)->toBe(AutoUpgradePlan::Basic)
        ->and($upgrade->from->addon)->toBe(PlanAddon::Big)
        ->and($upgrade->to->addon)->toBeNull()
        ->and($upgrade->to->profiles_limit)->toBe(25)
        ->and($upgrade->amount)->toBe(4.5)
        ->and($upgrade->currency)->toBe('usd')
        ->and($upgrade->invoice_id)->toBe('invoice')
        ->and($user->toArray())->toBe($raw);
});

test('validate-jwt profiles expose stored labels and client approval', function (): void {
    $jwt = ValidateJwtResponse::fromArray(['success' => true, 'profile' => [
        'username' => 'profile',
        'social_accounts' => ['tiktok' => null, 'instagram' => ['handle' => 'brand']],
        'ui_labels' => ['connect.connectButton' => 'Bağlan', 'bad' => 123, 0 => 'numeric key'],
        'client_approval' => true,
    ]]);

    expect($jwt->success)->toBeTrue()
        ->and($jwt->profile?->username)->toBe('profile')
        ->and($jwt->profile?->social_accounts->instagram?->handle)->toBe('brand')
        ->and($jwt->profile?->social_accounts->tiktok)->toBeNull()
        ->and($jwt->profile?->ui_labels)->toBe(['connect.connectButton' => 'Bağlan'])
        ->and($jwt->profile?->client_approval)->toBeTrue()
        ->and(ValidateJwtResponse::fromArray(['profile' => 'invalid'])->profile)->toBeNull()
        ->and(ValidateJwtResponse::fromArray(['profile' => []])->profile?->ui_labels)->toBe([]);
});
