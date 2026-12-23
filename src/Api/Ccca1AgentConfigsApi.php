<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiException, B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigApiModel};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ccca1AgentConfigsApi extends InfobipSDK
{
    public static function getByAgentId(
        string $agentId,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigApiModel {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigApiModel $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccca/1/agent-configs/{agentId}',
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
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigApiModel::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
