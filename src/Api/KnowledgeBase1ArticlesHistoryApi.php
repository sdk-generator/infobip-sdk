<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PageArticleVersionDetailResponse};
use \InfobipSDK\Query\GetArticleVersionsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class KnowledgeBase1ArticlesHistoryApi extends InfobipSDK
{
    public static function getByArticleId(
        string $articleId,
        ?GetArticleVersionsQuery $query = null,
        ?Connector $connector = null,
    ): PageArticleVersionDetailResponse {
        /** @var PageArticleVersionDetailResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/knowledge-base/1/articles/{articleId}/history',
            path: new UriParams(['articleId' => $articleId]),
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
            responses: [200 => PageArticleVersionDetailResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
