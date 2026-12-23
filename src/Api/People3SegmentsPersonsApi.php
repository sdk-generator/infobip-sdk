<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PagePersonV3};
use \InfobipSDK\Query\PageSizeSortQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class People3SegmentsPersonsApi extends InfobipSDK
{
    public static function getBySegmentId(
        int $segmentId,
        ?PageSizeSortQuery $query = null,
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
