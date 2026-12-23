<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, LogResponseLogKakaoAlimOutboundContent};
use \InfobipSDK\Query\GetOutboundKakaoAlimMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoAlim1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundKakaoAlimMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): LogResponseLogKakaoAlimOutboundContent {
        /** @var LogResponseLogKakaoAlimOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/kakao-alim/1/logs',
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
            responses: [200 => LogResponseLogKakaoAlimOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
