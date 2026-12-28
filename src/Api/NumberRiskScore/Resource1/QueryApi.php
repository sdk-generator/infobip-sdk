<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRiskScore\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, NrsApiRequest, NrsApiResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class QueryApi extends InfobipSDK
{
    public static function post(
        NrsApiRequest $body,
        ?Connector $connector = null,
    ): NrsApiResponse {
        /** @var NrsApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number-risk-score/1/query',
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
            responses: [200 => NrsApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
