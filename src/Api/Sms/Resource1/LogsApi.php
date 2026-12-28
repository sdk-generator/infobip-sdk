<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Sms\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, WhatsappApiException};
use \InfobipSDK\DTOs\Sms\Resource1\Logs\Get\LogsResponse;
use \InfobipSDK\Query\Sms\Resource1\Logs\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class LogsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): LogsResponse {
        $connector = self::connection($connector);
        /** @var LogsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/1/logs',
            query: $query,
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
            responses: [200 => ['application/json' => LogsResponse::class, 'application/xml' => LogsResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
