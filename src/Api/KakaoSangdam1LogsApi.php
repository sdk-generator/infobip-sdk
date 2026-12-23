<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215LogResponseLogKakaoSangdamOutboundContent
};
use \InfobipSDK\Query\GetOutboundKakaoSangdamMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoSangdam1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundKakaoSangdamMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215LogResponseLogKakaoSangdamOutboundContent {
        /** @var N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215LogResponseLogKakaoSangdamOutboundContent $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/kakao-sangdam/1/logs',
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
            responses: [200 => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215LogResponseLogKakaoSangdamOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
