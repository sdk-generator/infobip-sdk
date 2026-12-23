<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6IpResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Email1IpManagementIpsCommissionApi extends InfobipSDK
{
    public static function post(
        ?Connector $connector = null,
    ): N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6IpResponse {
        /** @var N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6IpResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/email/1/ip-management/ips/commission',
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
            responses: [200 => N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6IpResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
