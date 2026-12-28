<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Context\Resource1\Summary;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PersonSummaryApiResponse};
use \InfobipSDK\Path\Context\Resource1\Summary\Person\ByPersonId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PersonApi extends InfobipSDK
{
    public static function getByPersonId(
        ByPersonId $path,
        ?Connector $connector = null,
    ): PersonSummaryApiResponse {
        /** @var PersonSummaryApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/context/1/summary/person/{personId}',
            path: $path,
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
            responses: [200 => PersonSummaryApiResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
