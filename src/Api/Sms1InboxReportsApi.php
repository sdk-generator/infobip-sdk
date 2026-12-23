<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, SmsMoReportResponse};
use \InfobipSDK\Query\GetInboundSmsMessagesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms1InboxReportsApi extends InfobipSDK
{
    public static function get(
        ?GetInboundSmsMessagesQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): SmsMoReportResponse {
        $connector = self::connection($connector);
        /** @var SmsMoReportResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/1/inbox/reports',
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
            responses: [200 => ['application/json' => SmsMoReportResponse::class, 'application/xml' => SmsMoReportResponse::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
