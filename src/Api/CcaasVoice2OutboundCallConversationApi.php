<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OutboundCallConversationRequestApiModel,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OutboundCallConversationResponseApiModel,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CcaasVoice2OutboundCallConversationApi extends InfobipSDK
{
    public static function post(
        B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OutboundCallConversationRequestApiModel $body,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OutboundCallConversationResponseApiModel {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OutboundCallConversationResponseApiModel $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/voice/2/outbound-call-conversation',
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
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OutboundCallConversationResponseApiModel::class, 400 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
