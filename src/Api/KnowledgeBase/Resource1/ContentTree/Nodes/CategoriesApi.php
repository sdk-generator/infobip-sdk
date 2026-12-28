<?php
declare(strict_types=1);

namespace InfobipSDK\Api\KnowledgeBase\Resource1\ContentTree\Nodes;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PageTreeNodeResponse};
use \InfobipSDK\Query\KnowledgeBase\Resource1\ContentTree\Nodes\Categories\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CategoriesApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): PageTreeNodeResponse {
        /** @var PageTreeNodeResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/knowledge-base/1/content-tree/nodes/categories',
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
            responses: [200 => PageTreeNodeResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
