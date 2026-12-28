<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Zalo\Resource1\Sender\BySender;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PublicKeyResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PublicKeyApi extends InfobipSDK
{
    public static function getBySender(
        string $sender,
        ?Connector $connector = null,
    ): PublicKeyResponse {
        /** @var PublicKeyResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/zalo/1/sender/{sender}/public-key',
            path: new UriParams(['sender' => $sender]),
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
            responses: [200 => PublicKeyResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySender(
        string $sender,
        ?Connector $connector = null,
    ): PublicKeyResponse {
        /** @var PublicKeyResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/zalo/1/sender/{sender}/public-key',
            path: new UriParams(['sender' => $sender]),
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
            responses: [200 => PublicKeyResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 409 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
