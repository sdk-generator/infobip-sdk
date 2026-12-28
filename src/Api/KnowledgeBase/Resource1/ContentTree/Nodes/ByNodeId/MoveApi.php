<?php
declare(strict_types=1);

namespace InfobipSDK\Api\KnowledgeBase\Resource1\ContentTree\Nodes\ByNodeId;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, MoveTreeNodeRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MoveApi extends InfobipSDK
{
    public static function postByNodeId(
        string $nodeId,
        MoveTreeNodeRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/knowledge-base/1/content-tree/nodes/{nodeId}/move',
            path: new UriParams(['nodeId' => $nodeId]),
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
