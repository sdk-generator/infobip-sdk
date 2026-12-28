<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Subscriptions\Resource1\Certificates\Test;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, CertificateConnectionTestRequest, CertificateConnectionTestResponse, WhatsappApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class WebhookApi extends InfobipSDK
{
    public static function post(
        CertificateConnectionTestRequest $body,
        ?Connector $connector = null,
    ): CertificateConnectionTestResponse {
        /** @var CertificateConnectionTestResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/subscriptions/1/certificates/test/webhook',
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
            responses: [200 => CertificateConnectionTestResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
