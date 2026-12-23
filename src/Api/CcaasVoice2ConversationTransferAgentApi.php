<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, StatusResponse2, TransferToAgentRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CcaasVoice2ConversationTransferAgentApi extends InfobipSDK
{
    public static function patchByConversationId(
        string $conversationId,
        TransferToAgentRequest $body,
        ?Connector $connector = null,
    ): StatusResponse2 {
        /** @var StatusResponse2 $result */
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
            responses: [200 => StatusResponse2::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusResponse2::class, 409 => StatusResponse2::class, 412 => StatusResponse2::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
