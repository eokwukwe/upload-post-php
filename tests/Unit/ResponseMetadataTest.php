<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\Responses\HistoryResponse;
use Softgeng\UploadPost\Data\Responses\QueueSettingsResponse;
use Softgeng\UploadPost\Data\Responses\StatusResponse;
use Softgeng\UploadPost\Data\Responses\UploadResponse;
use Softgeng\UploadPost\Data\Responses\UserResponse;

test('successful retries leave the original platform failure intact', function (): void {
    $retry = ['request_id' => 'second', 'success' => true, 'post_url' => 'https://example.com/post'];
    $raw = [
        'results' => [['platform' => 'instagram', 'success' => false, 'retried_in' => $retry]],
        'retries' => [[
            'request_id' => 'second', 'retry_of_request_id' => 'first',
            'results' => ['instagram' => ['success' => true]],
        ]],
    ];
    $status = StatusResponse::fromArray($raw);
    $result = $status->results->instagram;

    expect($result->success)->toBeFalse()
        ->and($result->retried_in?->success)->toBeTrue()
        ->and($result->retried_in?->post_url)->toBe($retry['post_url'])
        ->and($result->retried_in?->request_id)->toBe('second')
        ->and($status->retries[0]->request_id)->toBe('second')
        ->and($status->retries[0]->retry_of_request_id)->toBe('first')
        ->and($status->retries[0]->results->instagram->platform)->toBe('instagram')
        ->and($status->retries[0]->results->instagram->success)->toBeTrue()
        ->and($status->toArray())->toBe($raw);
});

test('status and history distinguish delayed platform identifiers from post IDs', function (): void {
    $post = ['platform' => 'tiktok', 'platform_post_id' => '001', 'post_id_resolved_late' => true];
    $result = StatusResponse::fromArray(['results' => [$post]])->results->tiktok;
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
    $user = UserResponse::fromArray($raw);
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
        ->and($upgrade->from->plan)->toBe('Basic')
        ->and($upgrade->from->addon)->toBe('big')
        ->and($upgrade->to->profiles_limit)->toBe(25)
        ->and($upgrade->amount)->toBe(4.5)
        ->and($upgrade->currency)->toBe('usd')
        ->and($upgrade->invoice_id)->toBe('invoice')
        ->and($user->toArray())->toBe($raw);
});
