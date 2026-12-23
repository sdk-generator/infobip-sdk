<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5PublicKeyResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Zalo1SenderPublicKeyApi extends InfobipSDK
{
    public static function getBySender(
        string $sender,
        ?Connector $connector = null,
    ): N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5PublicKeyResponse {
        /** @var N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5PublicKeyResponse $result */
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
            responses: [200 => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5PublicKeyResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySender(
        string $sender,
        ?Connector $connector = null,
    ): N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5PublicKeyResponse {
        /** @var N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5PublicKeyResponse $result */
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
            responses: [200 => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5PublicKeyResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 409 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
