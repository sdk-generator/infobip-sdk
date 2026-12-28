<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\EmbeddedSignup\Registrations\Senders\BySender;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, OtpRequest, VerifyCodeRequest, WhatsappApiException};
use \InfobipSDK\Path\Whatsapp\Resource1\EmbeddedSignup\Registrations\Senders\BySender\Verification;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VerificationApi extends InfobipSDK
{
    public static function postBySender(
        Verification $path,
        VerifyCodeRequest $body,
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
            responses: [202 => null, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function putBySender(
        Verification $path,
        OtpRequest $body,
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
            responses: [202 => null, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
