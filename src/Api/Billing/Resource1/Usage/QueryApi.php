<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Billing\Resource1\Usage;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, QueryAggregateDataResponse, QueryBillingUsageRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class QueryApi extends InfobipSDK
{
    public static function post(
        QueryBillingUsageRequest $body,
        ?Connector $connector = null,
    ): QueryAggregateDataResponse {
        /** @var QueryAggregateDataResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing/1/usage/query',
            body: $body,
            contentType: 'application/json',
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
            responses: [201 => QueryAggregateDataResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
