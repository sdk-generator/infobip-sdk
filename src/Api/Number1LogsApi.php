<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N4033c81feb806caaa02f9cef553f79f0137a7aaa85d200d9d5e6449874c43c3dNcLogResponse,
    N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException
};
use \InfobipSDK\Query\GetNumberContextLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Number1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetNumberContextLogsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N4033c81feb806caaa02f9cef553f79f0137a7aaa85d200d9d5e6449874c43c3dNcLogResponse {
        $connector = self::connection($connector);
        /** @var N4033c81feb806caaa02f9cef553f79f0137a7aaa85d200d9d5e6449874c43c3dNcLogResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number/1/logs',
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
            responses: [200 => ['application/json' => N4033c81feb806caaa02f9cef553f79f0137a7aaa85d200d9d5e6449874c43c3dNcLogResponse::class, 'application/xml' => N4033c81feb806caaa02f9cef553f79f0137a7aaa85d200d9d5e6449874c43c3dNcLogResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
