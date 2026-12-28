<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource3\Segments\BySegmentId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PagePersonV3};
use \InfobipSDK\Query\People\Resource3\Segments\BySegmentId\Persons\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PersonsApi extends InfobipSDK
{
    public static function getBySegmentId(
        int $segmentId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): PagePersonV3 {
        /** @var PagePersonV3 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/people/3/segments/{segmentId}/persons',
            path: new UriParams(['segmentId' => $segmentId]),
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
            responses: [200 => PagePersonV3::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
