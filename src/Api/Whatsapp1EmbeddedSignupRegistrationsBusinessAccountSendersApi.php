<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N2d9ba0ce97cbc02fae57e41d1bc0e149a861cca6355f94de8d80841221b66e06ApiException,
    N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75PhoneNumberRequest,
    N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75WhatsAppSenderRegistrationResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Whatsapp1EmbeddedSignupRegistrationsBusinessAccountSendersApi extends InfobipSDK
{
    public static function postByBusinessAccountId(
        int $businessAccountId,
        N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75PhoneNumberRequest $body,
        ?Connector $connector = null,
    ): N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75WhatsAppSenderRegistrationResponse {
        /** @var N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75WhatsAppSenderRegistrationResponse $result */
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
            responses: [202 => N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75WhatsAppSenderRegistrationResponse::class, 400 => N2d9ba0ce97cbc02fae57e41d1bc0e149a861cca6355f94de8d80841221b66e06ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N2d9ba0ce97cbc02fae57e41d1bc0e149a861cca6355f94de8d80841221b66e06ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
