<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B41d7b140d24800c94ddcc7df92e32ab37fc7d5f310ce1050b04561c5e59a3b7LogsResponse,
    N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException
};
use \InfobipSDK\Query\GetOutboundSmsMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundSmsMessageLogsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): B41d7b140d24800c94ddcc7df92e32ab37fc7d5f310ce1050b04561c5e59a3b7LogsResponse {
        $connector = self::connection($connector);
        /** @var B41d7b140d24800c94ddcc7df92e32ab37fc7d5f310ce1050b04561c5e59a3b7LogsResponse $result */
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
            responses: [200 => ['application/json' => B41d7b140d24800c94ddcc7df92e32ab37fc7d5f310ce1050b04561c5e59a3b7LogsResponse::class, 'application/xml' => B41d7b140d24800c94ddcc7df92e32ab37fc7d5f310ce1050b04561c5e59a3b7LogsResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
