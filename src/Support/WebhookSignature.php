<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Support;

final class WebhookSignature
{
    /**
     * Checks an Upload-Post webhook request: HMAC_SHA256(webhook_secret, "<timestamp>.<raw body>").
     *
     * @param  string  $payload  The raw request body, before any JSON decoding
     * @param  string|null  $signature  The X-Upload-Post-Signature header, sha256=<hex>
     * @param  string|null  $timestamp  The X-Upload-Post-Timestamp header, Unix seconds
     * @param  int  $tolerance  Seconds a timestamp may differ from now, against replays
     */
    public static function verify(
        string $secret,
        string $payload,
        ?string $signature,
        ?string $timestamp,
        int $tolerance = 300,
    ): bool {
        // A blank secret would let anyone sign a forged body.
        if (trim($secret) === '' || $signature === null || $timestamp === null || ! ctype_digit($timestamp) || abs(time() - (int) $timestamp) > $tolerance) {
            return false;
        }

        return hash_equals('sha256='.hash_hmac('sha256', $timestamp.'.'.$payload, $secret), $signature);
    }
}
