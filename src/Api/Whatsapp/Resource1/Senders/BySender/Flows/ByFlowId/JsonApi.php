<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\AddFlowJson;
use \InfobipSDK\DTOs\{AddFlowJsonResponse, ApiError, GetFlowJsonResponse};
use \InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId\Json;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class JsonApi extends InfobipSDK
{
    public static function getBySenderAndFlowId(
        Json $path,
        ?Connector $connector = null,
    ): GetFlowJsonResponse {
        /** @var GetFlowJsonResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/senders/{sender}/flows/{flowId}/json',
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
            responses: [200 => GetFlowJsonResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySenderAndFlowId(
        Json $path,
        AddFlowJson $body,
        ?Connector $connector = null,
    ): AddFlowJsonResponse {
        /** @var AddFlowJsonResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/whatsapp/1/senders/{sender}/flows/{flowId}/json',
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
            responses: [201 => AddFlowJsonResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
