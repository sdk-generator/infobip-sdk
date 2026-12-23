<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, FlowPreview};
use \InfobipSDK\Path\FlowIdSenderPathdb9bc383;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1SendersFlowsPreviewApi extends InfobipSDK
{
    public static function getBySenderAndFlowId(
        FlowIdSenderPathdb9bc383 $path,
        ?Connector $connector = null,
    ): FlowPreview {
        /** @var FlowPreview $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/senders/{sender}/flows/{flowId}/preview',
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
            responses: [200 => FlowPreview::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
