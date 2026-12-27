<?php

declare(strict_types=1);

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\CreateCommentData;
use Softgeng\UploadPost\Data\Responses\CreateCommentResponse;
use Softgeng\UploadPost\Data\Responses\UploadResponse;
use Softgeng\UploadPost\Data\UploadDocumentData;
use Softgeng\UploadPost\Data\UploadPhotosData;
use Softgeng\UploadPost\Data\UploadTextData;
use Softgeng\UploadPost\Data\UploadVideoData;
use Softgeng\UploadPost\Enums\Platform;
use Softgeng\UploadPost\Enums\UploadStatus;
use Softgeng\UploadPost\Exceptions\UploadPostConnectionException;
use Softgeng\UploadPost\Exceptions\UploadPostException;
use Softgeng\UploadPost\Exceptions\UploadPostValidationException;
use Softgeng\UploadPost\Support\UploadPostConfig;
use Softgeng\UploadPost\UploadPostClient;

it('posts text upload as multipart', function (): void {
    $http = new HttpFactory;
    $http->fake([
        'https://api.upload-post.com/api/upload_text' => $http->response(['request_id' => 'req_123', 'status' => 'queued'], 200),
    ]);

    $client = new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $http);

    $response = $client->uploadText(new UploadTextData(
        common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Hello', async_upload: true),
        link_url: 'https://example.com',
    ));

    expect($response->request_id)->toBe('req_123');

    $http->assertSent(fn ($request): bool => $request->hasHeader('Authorization', 'Apikey test'));
});

it('keeps shared and per-image alt text distinct on the wire', function (): void {
    $http = new HttpFactory;
    $http->fake(['*' => $http->response(['success' => true])]);
    $client = new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $http);
    $client->uploadPhotos(UploadPhotosData::fromArray([
        'user' => 'profile', 'platform' => ['threads', 'x'],
        'photos' => ['https://example.com/a.jpg', 'https://example.com/b.jpg'],
        'options' => ['threads' => ['threads_alt_text' => 'Shared'], 'x' => ['x_alt_text' => ['First', 'Second']]],
    ]));

    $body = $http->recorded()->first()[0]->body();
    expect(substr_count($body, 'name="photos[]"'))->toBe(2)
        ->and(substr_count($body, 'name="platform[]"'))->toBe(2)
        ->and($body)->toMatch('/name="threads_alt_text"[^\r]*\r\n(?:[^\r]+\r\n)*\r\nShared\r\n/')
        ->not->toContain('name="threads_alt_text[]"')
        ->toContain('name="x_alt_text"', '["First","Second"]');
});

it('sends idempotency keys with the documented upload types', function (): void {
    $http = new HttpFactory;
    $http->fake([
        'https://api.upload-post.com/api/upload' => $http->response(['request_id' => 'req_video'], 200),
        'https://api.upload-post.com/api/upload_photos' => $http->response(['request_id' => 'req_photos'], 200),
        'https://api.upload-post.com/api/upload_text' => $http->response(['request_id' => 'req_text'], 200),
        'https://api.upload-post.com/api/upload_document' => $http->response(['request_id' => 'req_document'], 200),
    ]);

    $client = new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $http);

    $common = new CommonUploadData(user: 'profile', platform: [Platform::LinkedIn], title: 'Hello');

    $client->uploadVideo(new UploadVideoData(
        video: 'https://example.com/video.mp4',
        common: $common,
        idempotency_key: 'idem-video',
    ));
    $client->uploadPhotos(new UploadPhotosData(
        photos: ['https://example.com/photo.jpg'],
        common: $common,
        idempotency_key: 'idem-photos',
    ));
    $client->uploadText(new UploadTextData(
        common: $common,
        idempotency_key: 'idem-text',
    ));
    $client->uploadDocument(new UploadDocumentData(
        document: 'https://example.com/document.pdf',
        user: 'profile',
        title: 'Document',
        platform: [Platform::LinkedIn],
    ));

    foreach ($http->recorded() as [$request]) {
        expect($request->header('Content-Type')[0])->toStartWith('multipart/form-data;')
            ->and($request->body())->toContain('name="platform[]"', 'linkedin');
    }

    $http->assertSent(fn ($request): bool => $request->url() === 'https://api.upload-post.com/api/upload'
        && $request->hasHeader('X-Idempotency-Key', 'idem-video'));
    $http->assertSent(fn ($request): bool => $request->url() === 'https://api.upload-post.com/api/upload_photos'
        && $request->hasHeader('X-Idempotency-Key', 'idem-photos'));
    $http->assertSent(fn ($request): bool => $request->url() === 'https://api.upload-post.com/api/upload_text'
        && $request->hasHeader('X-Idempotency-Key', 'idem-text'));
    $http->assertSent(fn ($request): bool => $request->url() === 'https://api.upload-post.com/api/upload_document'
        && ! $request->hasHeader('X-Idempotency-Key'));
});

it('uses the explicit api key when make receives an existing config', function (): void {
    $http = new HttpFactory;
    $http->fake([
        'https://api.upload-post.com/api/uploadposts/status*' => $http->response(['status' => 'completed'], 200),
    ]);

    $client = UploadPostClient::make('fresh-key', new UploadPostConfig(apiKey: 'stale-key'), $http);

    $client->getStatus('req_123');

    $http->assertSent(fn ($request): bool => $request->hasHeader('Authorization', 'Apikey fresh-key'));
});

it('can be created with only an api key through make', function (): void {
    $http = new HttpFactory;
    $http->fake([
        'https://api.upload-post.com/api/uploadposts/status*' => $http->response(['status' => 'completed'], 200),
    ]);

    $client = UploadPostClient::make('fresh-key', httpFactory: $http);

    expect($client->getStatus('req_123')->status)->toBe(UploadStatus::Completed);

    $http->assertSent(fn ($request): bool => $request->hasHeader('Authorization', 'Apikey fresh-key'));
});

it('does not retry JSON mutations but retries read requests', function (): void {
    $http = new HttpFactory;
    $mutationAttempts = 0;
    $readAttempts = 0;
    $http->fake(function ($request) use (&$mutationAttempts, &$readAttempts, $http) {
        if (str_contains($request->url(), '/uploadposts/comments/create')) {
            $mutationAttempts++;

            return $http->response(['message' => 'temporary failure'], $mutationAttempts === 1 ? 500 : 200);
        }

        if (str_contains($request->url(), '/uploadposts/status')) {
            $readAttempts++;

            return $http->response(['status' => 'completed'], $readAttempts === 1 ? 500 : 200);
        }

        return $http->response([], 404);
    });

    $client = new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $http);

    expect(fn (): CreateCommentResponse => $client->createComment(new CreateCommentData(
        platform: Platform::Facebook,
        user: 'profile',
        message: 'Hello',
        post_id: 'post_123',
    )))->toThrow(UploadPostException::class)
        ->and($client->getStatus('req_123')->status)->toBe(UploadStatus::Completed)
        ->and($mutationAttempts)->toBe(1)
        ->and($readAttempts)->toBe(2);
});

it('preserves error details and mixed platform outcomes', function (int $status, bool $validation, string $class): void {
    $payload = [
        'error' => 'Publishing failed',
        'error_code' => 'invalid_parameter',
        'request_id' => 'request-42',
        'results' => [
            'x' => ['success' => true, 'post_id' => '123'],
            'linkedin' => ['success' => false, 'error' => 'Title too long', 'linkedin_status' => 422],
        ],
        'extra' => ['reason' => 'provider'],
    ];
    $http = new HttpFactory;
    $http->fake(['*' => $http->response($payload, $status)]);
    $client = new UploadPostClient(new UploadPostConfig(apiKey: 'test', throwOnValidation: $validation), $http);

    expect(fn (): UploadResponse => $client->uploadText(new UploadTextData(
        common: new CommonUploadData(user: 'profile', platform: [Platform::X, Platform::LinkedIn], title: 'Hello'),
    )))->toThrow(function (UploadPostException $e) use ($class, $status, $payload): void {
        expect($e::class)->toBe($class)
            ->and($e->status)->toBe($status)
            ->and($e->error_code)->toBe('invalid_parameter')
            ->and($e->request_id)->toBe('request-42')
            ->and($e->results->x->post_id)->toBe('123')
            ->and($e->results->linkedin->error)->toBe('Title too long')
            ->and($e->results->linkedin->linkedin_status)->toBe(422)
            ->and($e->payload)->toBe($payload);
    });
})->with([
    [400, true, UploadPostException::class],
    [422, true, UploadPostValidationException::class],
    [422, false, UploadPostException::class],
]);

it('throws a validation exception for 422 responses by default', function (): void {
    $http = new HttpFactory;
    $http->fake([
        'https://api.upload-post.com/api/upload_text' => $http->response(['message' => 'Invalid payload'], 422),
    ]);

    $client = new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $http);

    expect(fn (): UploadResponse => $client->uploadText(new UploadTextData(
        common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Hello'),
    )))->toThrow(UploadPostValidationException::class, 'Upload-Post API error [422]: Invalid payload');
});

it('can throw the base exception for 422 responses when validation exceptions are disabled', function (): void {
    $http = new HttpFactory;
    $http->fake([
        'https://api.upload-post.com/api/upload_text' => $http->response(['message' => 'Invalid payload'], 422),
    ]);

    $client = new UploadPostClient(new UploadPostConfig(apiKey: 'test', throwOnValidation: false), $http);

    expect(fn (): UploadResponse => $client->uploadText(new UploadTextData(
        common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Hello'),
    )))->toThrow(UploadPostException::class, 'Upload-Post API error [422]: Invalid payload');
});

it('uses response bodies and unknown fallbacks for api errors', function (): void {
    $data = new UploadTextData(
        common: new CommonUploadData(user: 'profile', platform: [Platform::X], title: 'Hello'),
    );

    $bodyHttp = new HttpFactory;
    $bodyHttp->fake([
        'https://api.upload-post.com/api/upload_text' => $bodyHttp->response('Plain failure', 500),
    ]);

    expect(fn (): UploadResponse => (new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $bodyHttp))->uploadText($data))
        ->toThrow(UploadPostException::class, 'Upload-Post API error [500]: Plain failure');

    $scalarHttp = new HttpFactory;
    $scalarHttp->fake([
        'https://api.upload-post.com/api/upload_text' => $scalarHttp->response(['message' => 123], 500),
    ]);

    expect(fn (): UploadResponse => (new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $scalarHttp))->uploadText($data))
        ->toThrow(UploadPostException::class, 'Upload-Post API error [500]: 123');

    $unknownHttp = new HttpFactory;
    $unknownHttp->fake([
        'https://api.upload-post.com/api/upload_text' => $unknownHttp->response('', 422),
    ]);

    expect(fn (): UploadResponse => (new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $unknownHttp))->uploadText($data))
        ->toThrow(UploadPostValidationException::class, 'Upload-Post API error [422]: Unknown API error');
});

it('wraps illuminate connection exceptions', function (): void {
    $http = new HttpFactory;
    $http->fake(fn (): never => throw new ConnectionException('network down'));

    $client = new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $http);

    expect(fn (): Softgeng\UploadPost\Data\Responses\StatusResponse => $client->getStatus('req_123'))
        ->toThrow(UploadPostConnectionException::class, 'Could not connect to Upload-Post API: network down');
});

it('reports thrown HTTP error responses as API errors and lets other exceptions propagate', function (): void {
    $http = new HttpFactory;
    $http->fake(fn (): never => throw new Illuminate\Http\Client\RequestException(new Illuminate\Http\Client\Response(new GuzzleHttp\Psr7\Response(502, [], '{"message":"Bad gateway"}'))));
    $other = new HttpFactory;
    $other->fake(fn (): never => throw new RuntimeException('boom'));

    expect(fn (): Softgeng\UploadPost\Data\Responses\StatusResponse => (new UploadPostClient(new UploadPostConfig(apiKey: 'test', retryTimes: 1), $http))->getStatus('req_123'))
        ->toThrow(function (UploadPostException $e): void {
            expect($e->status)->toBe(502)->and($e->getMessage())->toBe('Upload-Post API error [502]: Bad gateway');
        })
        ->and(fn (): Softgeng\UploadPost\Data\Responses\StatusResponse => (new UploadPostClient(new UploadPostConfig(apiKey: 'test'), $other))->getStatus('req_123'))
        ->toThrow(RuntimeException::class, 'boom');
});

it('retries reads only after connection failures and server errors', function (int|string $first, int $attempts): void {
    $http = new HttpFactory;
    $count = 0;
    $http->fake(function () use (&$count, $first, $http) {
        $count++;
        if ($count === 1 && $first === 'connection') {
            throw new ConnectionException('reset');
        }

        return $http->response(['status' => 'completed'], $count === 1 ? $first : 200);
    });
    $client = new UploadPostClient(new UploadPostConfig(apiKey: 'test', retrySleepMs: 0), $http);

    try {
        $client->getStatus('req_123');
    } catch (UploadPostException) {
    }

    expect($count)->toBe($attempts);
})->with([
    'connection failure' => ['connection', 2],
    'server error' => [503, 2],
    'rate limit' => [429, 1],
    'client error' => [404, 1],
]);
