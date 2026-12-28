<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Voice\Resource2\Conversation\ByConversationId\Transfer;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, TransferToExternalRequest, WhatsappApiException};
use \InfobipSDK\DTOs\Ccaas\Voice\Resource2\AccountRecordingConfig\Post\StatusResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ExternalNumberApi extends InfobipSDK
{
    public static function patchByConversationId(
        string $conversationId,
        TransferToExternalRequest $body,
        ?Connector $connector = null,
    ): StatusResponse {
        /** @var StatusResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/ccaas/voice/2/conversation/{conversationId}/transfer/external-number',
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
            responses: [200 => StatusResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 409 => StatusResponse::class, 412 => StatusResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
