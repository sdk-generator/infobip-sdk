<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateConnectionTestRequest,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateConnectionTestResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Subscriptions1CertificatesTestWebhookApi extends InfobipSDK
{
    public static function post(
        N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateConnectionTestRequest $body,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateConnectionTestResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateConnectionTestResponse $result */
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateConnectionTestResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
