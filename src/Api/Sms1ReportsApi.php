<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N1705572441d20bbbfe49765ca2bed87cd314f9c5c501048d5a9494385ff9f223SMSReportResponse,
    N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException
};
use \InfobipSDK\Query\GetOutboundSmsMessageDeliveryReportsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms1ReportsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundSmsMessageDeliveryReportsQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N1705572441d20bbbfe49765ca2bed87cd314f9c5c501048d5a9494385ff9f223SMSReportResponse {
        $connector = self::connection($connector);
        /** @var N1705572441d20bbbfe49765ca2bed87cd314f9c5c501048d5a9494385ff9f223SMSReportResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/1/reports',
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
            responses: [200 => ['application/json' => N1705572441d20bbbfe49765ca2bed87cd314f9c5c501048d5a9494385ff9f223SMSReportResponse::class, 'application/xml' => N1705572441d20bbbfe49765ca2bed87cd314f9c5c501048d5a9494385ff9f223SMSReportResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
