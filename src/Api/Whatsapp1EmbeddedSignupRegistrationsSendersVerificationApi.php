<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N2d9ba0ce97cbc02fae57e41d1bc0e149a861cca6355f94de8d80841221b66e06ApiException,
    N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75OtpRequest,
    N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75VerifyCodeRequest
};
use \InfobipSDK\Path\SenderPath77ad72de;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1EmbeddedSignupRegistrationsSendersVerificationApi extends InfobipSDK
{
    public static function postBySender(
        SenderPath77ad72de $path,
        N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75VerifyCodeRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/embedded-signup/registrations/senders/{sender}/verification',
            path: $path,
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
            responses: [202 => null, 400 => N2d9ba0ce97cbc02fae57e41d1bc0e149a861cca6355f94de8d80841221b66e06ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N2d9ba0ce97cbc02fae57e41d1bc0e149a861cca6355f94de8d80841221b66e06ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function putBySender(
        SenderPath77ad72de $path,
        N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75OtpRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/whatsapp/1/embedded-signup/registrations/senders/{sender}/verification',
            path: $path,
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
            responses: [202 => null, 400 => N2d9ba0ce97cbc02fae57e41d1bc0e149a861cca6355f94de8d80841221b66e06ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N2d9ba0ce97cbc02fae57e41d1bc0e149a861cca6355f94de8d80841221b66e06ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
