<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiError;
use \InfobipSDK\Path\FlowIdSenderPath5e19ecc3;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1SendersFlowsDeprecateApi extends InfobipSDK
{
    public static function postBySenderAndFlowId(
        FlowIdSenderPath5e19ecc3 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/senders/{sender}/flows/{flowId}/deprecate',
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
