<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleRefResponse,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edUpdateArticleStatusRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class KnowledgeBase1ArticlesStatusApi extends InfobipSDK
{
    public static function patchByArticleId(
        string $articleId,
        N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edUpdateArticleStatusRequest $body,
        ?Connector $connector = null,
    ): N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleRefResponse {
        /** @var N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleRefResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/knowledge-base/1/articles/{articleId}/status',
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
