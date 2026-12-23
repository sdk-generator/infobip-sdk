<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2QueryAggregateDataResponse,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2QueryBillingUsageRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Billing1UsageQueryApi extends InfobipSDK
{
    public static function post(
        N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2QueryBillingUsageRequest $body,
        ?Connector $connector = null,
    ): N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2QueryAggregateDataResponse {
        /** @var N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2QueryAggregateDataResponse $result */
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
            responses: [201 => N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2QueryAggregateDataResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
