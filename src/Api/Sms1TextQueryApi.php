<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, QuerySmsResponse};
use \InfobipSDK\Query\SendSmsMessageOverQueryParametersQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms1TextQueryApi extends InfobipSDK
{
    public static function get(
        SendSmsMessageOverQueryParametersQuery $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): QuerySmsResponse {
        $connector = self::connection($connector);
        /** @var QuerySmsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/1/text/query',
            query: $query,
            auth: [],
            responses: [200 => ['application/json' => QuerySmsResponse::class, 'application/xml' => QuerySmsResponse::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
