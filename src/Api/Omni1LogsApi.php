<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException,
    N1bf84e5ebfeebf0839825dcb3ba7bdfe29e9008eef02919c0c668629628db19eOmniLogsResponse
};
use \InfobipSDK\Query\GetOmniFailoverMessageLogsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Omni1LogsApi extends InfobipSDK
{
    public static function get(
        ?GetOmniFailoverMessageLogsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N1bf84e5ebfeebf0839825dcb3ba7bdfe29e9008eef02919c0c668629628db19eOmniLogsResponse {
        $connector = self::connection($connector);
        /** @var N1bf84e5ebfeebf0839825dcb3ba7bdfe29e9008eef02919c0c668629628db19eOmniLogsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/omni/1/logs',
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
            responses: [200 => ['application/json' => N1bf84e5ebfeebf0839825dcb3ba7bdfe29e9008eef02919c0c668629628db19eOmniLogsResponse::class, 'application/xml' => N1bf84e5ebfeebf0839825dcb3ba7bdfe29e9008eef02919c0c668629628db19eOmniLogsResponse::class], 400 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
