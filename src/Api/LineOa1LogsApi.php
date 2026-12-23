<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LogResponseLogLineOaOutboundContent
};
use \InfobipSDK\Query\GetOutboundLineOaMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LineOa1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundLineOaMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LogResponseLogLineOaOutboundContent {
        /** @var N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LogResponseLogLineOaOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/line-oa/1/logs',
            query: $query,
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
            responses: [200 => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LogResponseLogLineOaOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
