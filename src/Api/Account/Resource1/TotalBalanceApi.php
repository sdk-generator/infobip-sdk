<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Account\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, BalanceInfoResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TotalBalanceApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): BalanceInfoResponse {
        /** @var BalanceInfoResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/account/1/total-balance',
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
            responses: [200 => BalanceInfoResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
