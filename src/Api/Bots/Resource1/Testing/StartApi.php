<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Bots\Resource1\Testing;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, TestingStartRequest, TestingStartResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StartApi extends InfobipSDK
{
    public static function post(
        TestingStartRequest $body,
        ?Connector $connector = null,
    ): TestingStartResponse {
        /** @var TestingStartResponse $result */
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
            responses: [200 => TestingStartResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
