<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980SenderPublicKeyResponse,
    N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980UploadKeyApiDoc
};
use \InfobipSDK\Path\SenderPath3ff536b8;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1SendersPublicKeyApi extends InfobipSDK
{
    public static function getBySender(
        SenderPath3ff536b8 $path,
        ?Connector $connector = null,
    ): N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980SenderPublicKeyResponse {
        /** @var N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980SenderPublicKeyResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/senders/{sender}/public-key',
            path: $path,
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
            responses: [200 => N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980SenderPublicKeyResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySender(
        SenderPath3ff536b8 $path,
        N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980UploadKeyApiDoc $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/senders/{sender}/public-key',
            path: $path,
            body: $body,
            contentType: 'multipart/form-data',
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
