<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34QueryAiAssistantApiResponse,
    N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34SimpleAiAssistantQuery
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ai1AiassistantsQueryApi extends InfobipSDK
{
    public static function postByAssistantId(
        string $assistantId,
        N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34SimpleAiAssistantQuery $body,
        ?Connector $connector = null,
    ): N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34QueryAiAssistantApiResponse {
        /** @var N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34QueryAiAssistantApiResponse $result */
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
            responses: [200 => N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34QueryAiAssistantApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
