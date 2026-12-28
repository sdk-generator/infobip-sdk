<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Resource1\Agents\ByAgentId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ConversationResultPage, StatusCodeResponse};
use \InfobipSDK\Query\Ccaas\Resource1\Agents\ByAgentId\Conversations\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ConversationsApi extends InfobipSDK
{
    public static function getByAgentId(
        string $agentId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ConversationResultPage {
        /** @var ConversationResultPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/agents/{agentId}/conversations',
            path: new UriParams(['agentId' => $agentId]),
            query: $query,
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
            responses: [200 => ConversationResultPage::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
