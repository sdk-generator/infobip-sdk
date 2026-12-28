<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\SipTrunks\ServiceAddresses\Countries;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\PublicRegionArray;
use \InfobipSDK\DTOs\{ApiException, WhatsappApiException};
use \InfobipSDK\Query\Calls\Resource1\SipTrunks\ServiceAddresses\Countries\Regions\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RegionsApi extends InfobipSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): PublicRegionArray {
        /** @var PublicRegionArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/sip-trunks/service-addresses/countries/regions',
            query: $query,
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
            responses: [200 => PublicRegionArray::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
