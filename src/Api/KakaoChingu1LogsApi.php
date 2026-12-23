<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, LogResponseLogKakaoChinguOutboundContent};
use \InfobipSDK\Query\GetOutboundKakaoChinguMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoChingu1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundKakaoChinguMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): LogResponseLogKakaoChinguOutboundContent {
        /** @var LogResponseLogKakaoChinguOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/kakao-chingu/1/logs',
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
            responses: [200 => LogResponseLogKakaoChinguOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
