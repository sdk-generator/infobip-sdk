<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Signals\Resource1;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ErrorResponse, TrustedMsisdnRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TrustedMsisdnsApi extends InfobipSDK
{
    public static function delete(
        TrustedMsisdnRequest $body,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::DELETE,
            uri: '/signals/1/trusted-msisdns',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => 'mixed', 400 => ErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function post(
        TrustedMsisdnRequest $body,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::POST,
            uri: '/signals/1/trusted-msisdns',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => 'mixed', 400 => ErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
