<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreBase,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Vocalize2ScoresApi extends InfobipSDK
{
    public static function put(
        N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreBase $body,
        ?Connector $connector = null,
    ): N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreResponse {
        /** @var N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/vocalize/2/scores',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreResponse::class, 400 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError400::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
