<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbLogResponseLogViberBotOutboundContent
};
use \InfobipSDK\Query\GetOutboundViberBotMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ViberBot1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundViberBotMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbLogResponseLogViberBotOutboundContent {
        /** @var N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbLogResponseLogViberBotOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/viber-bot/1/logs',
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbLogResponseLogViberBotOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
