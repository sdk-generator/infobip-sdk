<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Context\Resource1\Memories;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, InteractionMemoryApiResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class InteractionApi extends InfobipSDK
{
    public static function getByInteractionId(
        string $interactionId,
        ?Connector $connector = null,
    ): InteractionMemoryApiResponse {
        /** @var InteractionMemoryApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/context/1/memories/interaction/{interactionId}',
            path: new UriParams(['interactionId' => $interactionId]),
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
            responses: [200 => InteractionMemoryApiResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
