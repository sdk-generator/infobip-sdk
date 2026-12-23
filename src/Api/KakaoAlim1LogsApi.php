<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454LogResponseLogKakaoAlimOutboundContent
};
use \InfobipSDK\Query\GetOutboundKakaoAlimMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoAlim1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundKakaoAlimMessageLogsQuery $query = null,
        ?Connector $connector = null,
    ): N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454LogResponseLogKakaoAlimOutboundContent {
        /** @var N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454LogResponseLogKakaoAlimOutboundContent $result */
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
            responses: [200 => N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454LogResponseLogKakaoAlimOutboundContent::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
