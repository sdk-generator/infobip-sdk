<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcNrsApiRequest,
    Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcNrsApiResponse, ApiError
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class NumberRiskScore1QueryApi extends InfobipSDK
{
    public static function post(
        Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcNrsApiRequest $body,
        ?Connector $connector = null,
    ): Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcNrsApiResponse {
        /** @var Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcNrsApiResponse $result */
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
            responses: [200 => Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcNrsApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
