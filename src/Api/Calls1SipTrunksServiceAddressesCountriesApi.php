<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\GetCountriesResponse200;
use \InfobipSDK\DTOs\ApiException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Calls1SipTrunksServiceAddressesCountriesApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): GetCountriesResponse200 {
        /** @var GetCountriesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/sip-trunks/service-addresses/countries',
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
            responses: [200 => GetCountriesResponse200::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
