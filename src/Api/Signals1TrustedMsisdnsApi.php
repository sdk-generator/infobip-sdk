<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7ErrorResponse,
    N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7TrustedMsisdnRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Signals1TrustedMsisdnsApi extends InfobipSDK
{
    public static function delete(
        N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7TrustedMsisdnRequest $body,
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
            responses: [200 => 'mixed', 400 => N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7ErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function post(
        N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7TrustedMsisdnRequest $body,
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
            responses: [200 => 'mixed', 400 => N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7ErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
