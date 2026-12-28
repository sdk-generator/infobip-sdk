<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\EmbeddedSignup\Registrations\BusinessAccount\ByBusinessAccountId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, PhoneNumberRequest, WhatsAppSenderRegistrationResponse, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SendersApi extends InfobipSDK
{
    public static function postByBusinessAccountId(
        int $businessAccountId,
        PhoneNumberRequest $body,
        ?Connector $connector = null,
    ): WhatsAppSenderRegistrationResponse {
        /** @var WhatsAppSenderRegistrationResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/embedded-signup/registrations/business-account/{businessAccountId}/senders',
            path: new UriParams(['businessAccountId' => $businessAccountId]),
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
            responses: [202 => WhatsAppSenderRegistrationResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
