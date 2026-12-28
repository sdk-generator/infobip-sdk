<?php
declare(strict_types=1);

namespace InfobipSDK\Api\KnowledgeBase\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PageCatalogRecordListItemResponse};
use \InfobipSDK\DTOs\KnowledgeBase\Resource1\Search\Post\SearchCriteria;
use \InfobipSDK\Query\KnowledgeBase\Resource1\Search\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SearchApi extends InfobipSDK
{
    public static function post(
        SearchCriteria $body,
        ?Post $query = null,
        ?Connector $connector = null,
    ): PageCatalogRecordListItemResponse {
        /** @var PageCatalogRecordListItemResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/knowledge-base/1/search',
            query: $query,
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
            responses: [200 => PageCatalogRecordListItemResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
