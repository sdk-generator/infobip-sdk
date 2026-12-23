<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleDetailResponse,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleRefResponse,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edCreateUpdateArticleRequest,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edPageArticleListItemResponse
};
use \InfobipSDK\Query\{GetArticleQuery, GetArticlesQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class KnowledgeBase1ArticlesApi extends InfobipSDK
{
    public static function get(
        ?GetArticlesQuery $query = null,
        ?Connector $connector = null,
    ): N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edPageArticleListItemResponse {
        /** @var N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edPageArticleListItemResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/knowledge-base/1/articles',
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
            responses: [200 => N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edPageArticleListItemResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edCreateUpdateArticleRequest $body,
        ?Connector $connector = null,
    ): N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleRefResponse {
        /** @var N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleRefResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/knowledge-base/1/articles',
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
            responses: [201 => N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleRefResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByArticleId(
        string $articleId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/knowledge-base/1/articles/{articleId}',
            path: new UriParams(['articleId' => $articleId]),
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByArticleId(
        string $articleId,
        ?GetArticleQuery $query = null,
        ?Connector $connector = null,
    ): N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleDetailResponse {
        /** @var N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleDetailResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/knowledge-base/1/articles/{articleId}',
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
            responses: [200 => N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleDetailResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByArticleId(
        string $articleId,
        N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edCreateUpdateArticleRequest $body,
        ?Connector $connector = null,
    ): N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleRefResponse {
        /** @var N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleRefResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/knowledge-base/1/articles/{articleId}',
            path: new UriParams(['articleId' => $articleId]),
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
            responses: [200 => N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleRefResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
