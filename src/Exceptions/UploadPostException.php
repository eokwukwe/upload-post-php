<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Exceptions;

use Exception;
use Illuminate\Http\Client\Response;
use Softgeng\UploadPost\Data\PlatformUploadResult;
use Softgeng\UploadPost\Data\Responses\ApiResponse;
use Throwable;

class UploadPostException extends Exception
{
    public readonly ?string $error_code;

    public readonly ?string $request_id;

    /** @var list<PlatformUploadResult> */
    public readonly array $results;

    /**
     * @param  array<string,mixed>|null  $payload
     */
    final public function __construct(
        string $message,
        public readonly ?int $status = null,
        public readonly ?array $payload = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $status ?? 0, $previous);
        $this->error_code = is_scalar($payload['error_code'] ?? null) ? (string) $payload['error_code'] : null;
        $this->request_id = is_scalar($payload['request_id'] ?? null) ? (string) $payload['request_id'] : null;
        $this->results = ApiResponse::platformResultsFrom($payload['results'] ?? null);
    }

    public static function fromResponse(Response $response): static
    {
        $payload = $response->json();
        $payload = is_array($payload) ? $payload : null;

        return new static(
            sprintf('Upload-Post API error [%s]: %s', $response->status(), self::responseMessage($response, $payload)),
            $response->status(),
            $payload,
        );
    }

    /**
     * @param  array<string, mixed>|null  $payload
     */
    protected static function responseMessage(Response $response, ?array $payload): string
    {
        $body = $response->body();
        $message = $payload['message']
            ?? $payload['detail']
            ?? $payload['error']
            ?? null;

        if (is_string($message) && $message !== '') {
            return $message;
        }

        if (is_scalar($message)) {
            return (string) $message;
        }

        if (is_array($message) || is_object($message)) {
            $encoded = json_encode($message, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

            if (is_string($encoded)) {
                return $encoded;
            }
        }

        return $body !== '' ? $body : 'Unknown API error';
    }
}
