<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource1\IpManagement\Ips;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, IpResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CommissionApi extends InfobipSDK
{
    public static function post(
        ?Connector $connector = null,
    ): IpResponse {
        /** @var IpResponse $result */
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
            responses: [200 => IpResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
