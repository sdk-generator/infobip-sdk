<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessInfoRequest,
    N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessInfoResponse
};
use \InfobipSDK\Path\SenderPath3ff536b8;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1SendersBusinessInfoApi extends InfobipSDK
{
    public static function getBySender(
        SenderPath3ff536b8 $path,
        ?Connector $connector = null,
    ): N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessInfoResponse {
        /** @var N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessInfoResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/senders/{sender}/business-info',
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
            responses: [200 => N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessInfoResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchBySender(
        SenderPath3ff536b8 $path,
        N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessInfoRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PATCH,
            uri: '/whatsapp/1/senders/{sender}/business-info',
            path: $path,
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
