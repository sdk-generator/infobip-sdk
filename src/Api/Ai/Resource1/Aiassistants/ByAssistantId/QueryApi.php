<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ai\Resource1\Aiassistants\ByAssistantId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, QueryAiAssistantApiResponse, SimpleAiAssistantQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class QueryApi extends InfobipSDK
{
    public static function postByAssistantId(
        string $assistantId,
        SimpleAiAssistantQuery $body,
        ?Connector $connector = null,
    ): QueryAiAssistantApiResponse {
        /** @var QueryAiAssistantApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ai/1/aiassistants/{assistantId}/query',
            path: new UriParams(['assistantId' => $assistantId]),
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
            responses: [200 => QueryAiAssistantApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
