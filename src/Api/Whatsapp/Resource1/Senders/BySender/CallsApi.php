<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\Senders\BySender;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, CallingManagementStatusResponse};
use \InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Calls;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CallsApi extends InfobipSDK
{
    public static function getBySender(
        Calls $path,
        ?Connector $connector = null,
    ): CallingManagementStatusResponse {
        /** @var CallingManagementStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/senders/{sender}/calls',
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
            responses: [200 => CallingManagementStatusResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
