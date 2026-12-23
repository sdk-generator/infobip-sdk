<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TransferToAgentRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CcaasVoice2ConversationTransferAgentApi extends InfobipSDK
{
    public static function patchByConversationId(
        string $conversationId,
        B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TransferToAgentRequest $body,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/ccaas/voice/2/conversation/{conversationId}/transfer/agent',
            path: new UriParams(['conversationId' => $conversationId]),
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
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 409 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 412 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
