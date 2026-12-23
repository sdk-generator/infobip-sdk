<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Cd5e571e477c0b81ca50ad592cf9f67cc32feded2012ec26d7fae09c0c2d5108SmsMoReportResponse,
    N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException
};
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
    ): Cd5e571e477c0b81ca50ad592cf9f67cc32feded2012ec26d7fae09c0c2d5108SmsMoReportResponse {
        $connector = self::connection($connector);
        /** @var Cd5e571e477c0b81ca50ad592cf9f67cc32feded2012ec26d7fae09c0c2d5108SmsMoReportResponse $result */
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
            responses: [200 => ['application/json' => Cd5e571e477c0b81ca50ad592cf9f67cc32feded2012ec26d7fae09c0c2d5108SmsMoReportResponse::class, 'application/xml' => Cd5e571e477c0b81ca50ad592cf9f67cc32feded2012ec26d7fae09c0c2d5108SmsMoReportResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
