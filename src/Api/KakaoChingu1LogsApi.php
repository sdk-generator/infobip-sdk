<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cLogResponseLogKakaoChinguOutboundContent
};
use \InfobipSDK\Query\GetOutboundKakaoChinguMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoChingu1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundKakaoChinguMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cLogResponseLogKakaoChinguOutboundContent {
        /** @var N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cLogResponseLogKakaoChinguOutboundContent $result */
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
            responses: [200 => N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cLogResponseLogKakaoChinguOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
