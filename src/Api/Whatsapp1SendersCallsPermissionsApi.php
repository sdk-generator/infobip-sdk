<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppCallingPermissionResponse
};
use \InfobipSDK\Path\IdentifierSenderPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1SendersCallsPermissionsApi extends InfobipSDK
{
    public static function getBySenderAndIdentifier(
        IdentifierSenderPath $path,
        ?Connector $connector = null,
    ): N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppCallingPermissionResponse {
        /** @var N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppCallingPermissionResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/senders/{sender}/calls/{identifier}/permissions',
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
            responses: [200 => N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppCallingPermissionResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
