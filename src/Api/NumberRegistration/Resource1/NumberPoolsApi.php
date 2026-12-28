<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, NumberPoolUsageApiPageResponse, WhatsappApiException};
use \InfobipSDK\Query\NumberRegistration\Resource1\NumberPools\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class NumberPoolsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): NumberPoolUsageApiPageResponse {
        /** @var NumberPoolUsageApiPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/number-pools',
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
            responses: [200 => NumberPoolUsageApiPageResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
