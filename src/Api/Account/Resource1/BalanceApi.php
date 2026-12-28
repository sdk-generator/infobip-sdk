<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Account\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{AccountBalance, ApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BalanceApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): AccountBalance {
        /** @var AccountBalance $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/account/1/balance',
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
            responses: [200 => AccountBalance::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
