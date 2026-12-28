<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Context\Resource1\Memories;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PersonMemorySearchApiResponse, SearchPersonMemoriesApiRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SearchApi extends InfobipSDK
{
    public static function post(
        SearchPersonMemoriesApiRequest $body,
        ?Connector $connector = null,
    ): PersonMemorySearchApiResponse {
        /** @var PersonMemorySearchApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/context/1/memories/search',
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
            responses: [200 => PersonMemorySearchApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
