<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccca\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{AgentConfigApiModel, ApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class AgentConfigsApi extends InfobipSDK
{
    public static function getByAgentId(
        string $agentId,
        ?Connector $connector = null,
    ): AgentConfigApiModel {
        /** @var AgentConfigApiModel $result */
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
            responses: [200 => AgentConfigApiModel::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
