<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Resource1\Agents\ByAgentId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, QueueAssignRequest, StatusCodeResponse};
use \InfobipSDK\Path\Ccaas\Resource1\Agents\ByAgentId\Queues\ByQueueId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class QueuesApi extends InfobipSDK
{
    public static function postByAgentId(
        string $agentId,
        QueueAssignRequest $body,
        ?Connector $connector = null,
    ): StatusCodeResponse {
        /** @var StatusCodeResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/1/agents/{agentId}/queues',
            path: new UriParams(['agentId' => $agentId]),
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
            responses: [200 => StatusCodeResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByAgentIdAndQueueId(
        ByQueueId $path,
        ?Connector $connector = null,
    ): StatusCodeResponse {
        /** @var StatusCodeResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/ccaas/1/agents/{agentId}/queues/{queueId}',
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
            responses: [200 => StatusCodeResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
