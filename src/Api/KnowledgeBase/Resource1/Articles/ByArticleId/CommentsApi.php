<?php
declare(strict_types=1);

namespace InfobipSDK\Api\KnowledgeBase\Resource1\Articles\ByArticleId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\CommentListItemResponseArray;
use \InfobipSDK\DTOs\{ApiError, CommentCreateUpdateRequest, CommentRefResponse};
use \InfobipSDK\Path\KnowledgeBase\Resource1\Articles\ByArticleId\Comments\ByCommentId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CommentsApi extends InfobipSDK
{
    public static function getByArticleId(
        string $articleId,
        ?Connector $connector = null,
    ): CommentListItemResponseArray {
        /** @var CommentListItemResponseArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/knowledge-base/1/articles/{articleId}/comments',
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
            responses: [200 => CommentListItemResponseArray::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByArticleId(
        string $articleId,
        CommentCreateUpdateRequest $body,
        ?Connector $connector = null,
    ): CommentRefResponse {
        /** @var CommentRefResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/knowledge-base/1/articles/{articleId}/comments',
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
            responses: [201 => CommentRefResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByArticleIdAndCommentId(
        ByCommentId $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/knowledge-base/1/articles/{articleId}/comments/{commentId}',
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }

    public static function putByArticleIdAndCommentId(
        ByCommentId $path,
        CommentCreateUpdateRequest $body,
        ?Connector $connector = null,
    ): CommentRefResponse {
        /** @var CommentRefResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/knowledge-base/1/articles/{articleId}/comments/{commentId}',
            path: $path,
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
            responses: [200 => CommentRefResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
