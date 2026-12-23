<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentResponse,
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentStatusRequest,
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ccaas1AgentsStatusApi extends InfobipSDK
{
    public static function putByAgentId(
        string $agentId,
        N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentStatusRequest $body,
        ?Connector $connector = null,
    ): N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentResponse {
        /** @var N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/1/agents/{agentId}/status',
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
            responses: [200 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentResponse::class, 400 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
