<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{AgentRecordingConfigApiModel, ApiException, StatusResponse2};
use \InfobipSDK\Query\GetConversationsAgentRecordingConfigsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CcaasVoice2AgentRecordingConfigsApi extends InfobipSDK
{
    public static function get(
        ?GetConversationsAgentRecordingConfigsQuery $query = null,
        ?Connector $connector = null,
    ): AgentRecordingConfigApiModel {
        /** @var AgentRecordingConfigApiModel $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/voice/2/agent-recording-configs',
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => AgentRecordingConfigApiModel::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByAgentId(
        string $agentId,
        ?Connector $connector = null,
    ): AgentRecordingConfigApiModel {
        /** @var AgentRecordingConfigApiModel $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/voice/2/agent-recording-configs/{agentId}',
            path: new UriParams(['agentId' => $agentId]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => AgentRecordingConfigApiModel::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusResponse2::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByAgentId(
        string $agentId,
        AgentRecordingConfigApiModel $body,
        ?Connector $connector = null,
    ): AgentRecordingConfigApiModel {
        /** @var AgentRecordingConfigApiModel $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/voice/2/agent-recording-configs/{agentId}',
            path: new UriParams(['agentId' => $agentId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => AgentRecordingConfigApiModel::class, 400 => StatusResponse2::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusResponse2::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByAgentId(
        string $agentId,
        AgentRecordingConfigApiModel $body,
        ?Connector $connector = null,
    ): AgentRecordingConfigApiModel {
        /** @var AgentRecordingConfigApiModel $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/voice/2/agent-recording-configs/{agentId}',
            path: new UriParams(['agentId' => $agentId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => AgentRecordingConfigApiModel::class, 400 => StatusResponse2::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusResponse2::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
