<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\GetContentTreeNodeResponse200;
use \InfobipSDK\DTO\{
    ApiError, CreateContentTreeNodeResponse201, CreateTreeNodeRequest, TreeNodeResponse, UpdateTreeNodeRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class KnowledgeBase1ContentTreeNodesApi extends InfobipSDK
{
    public static function post(
        CreateTreeNodeRequest $body,
        ?Connector $connector = null,
    ): CreateContentTreeNodeResponse201 {
        /** @var CreateContentTreeNodeResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/knowledge-base/1/content-tree/nodes',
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
            responses: [201 => CreateContentTreeNodeResponse201::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByNodeId(
        string $nodeId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/knowledge-base/1/content-tree/nodes/{nodeId}',
            path: new UriParams(['nodeId' => $nodeId]),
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

    public static function getByNodeId(
        string $nodeId,
        ?Connector $connector = null,
    ): GetContentTreeNodeResponse200 {
        /** @var GetContentTreeNodeResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/knowledge-base/1/content-tree/nodes/{nodeId}',
            path: new UriParams(['nodeId' => $nodeId]),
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
            responses: [200 => GetContentTreeNodeResponse200::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByNodeId(
        string $nodeId,
        UpdateTreeNodeRequest $body,
        ?Connector $connector = null,
    ): TreeNodeResponse {
        /** @var TreeNodeResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/knowledge-base/1/content-tree/nodes/{nodeId}',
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
            responses: [200 => TreeNodeResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
