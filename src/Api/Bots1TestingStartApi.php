<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2TestingStartRequest,
    N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2TestingStartResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Bots1TestingStartApi extends InfobipSDK
{
    public static function post(
        N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2TestingStartRequest $body,
        ?Connector $connector = null,
    ): N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2TestingStartResponse {
        /** @var N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2TestingStartResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/bots/1/testing/start',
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
            responses: [200 => N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2TestingStartResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
