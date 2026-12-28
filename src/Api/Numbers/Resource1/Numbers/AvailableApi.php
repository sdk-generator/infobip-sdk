<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Numbers\Resource1\Numbers;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, NumbersResponse};
use \InfobipSDK\Query\Numbers\Resource1\Numbers\Available\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AvailableApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): NumbersResponse {
        /** @var NumbersResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/1/numbers/available',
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
            responses: [200 => NumbersResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
