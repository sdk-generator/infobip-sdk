<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigApiModel,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigWrapUpApiModel,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse
};
use \InfobipSDK\Query\UpdateConversationsAgentWrapUpConfigQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ccca1AgentConfigsWrapUpApi extends InfobipSDK
{
    public static function putByAgentId(
        string $agentId,
        B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigWrapUpApiModel|null $body = null,
        ?UpdateConversationsAgentWrapUpConfigQuery $query = null,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigApiModel {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigApiModel $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccca/1/agent-configs/{agentId}/wrap-up',
            path: new UriParams(['agentId' => $agentId]),
            query: $query,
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
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigApiModel::class, 400 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
