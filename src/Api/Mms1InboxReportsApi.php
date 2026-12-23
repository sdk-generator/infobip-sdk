<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N62b589527d7474f21f086ddb07e8698e9fcfbbe16400c91718f1ab58d998c3f1MMSMoReportResponse
};
use \InfobipSDK\Query\GetInboundMmsMessagesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Mms1InboxReportsApi extends InfobipSDK
{
    public static function get(
        ?GetInboundMmsMessagesQuery $query = null,
        ?Connector $connector = null,
    ): N62b589527d7474f21f086ddb07e8698e9fcfbbe16400c91718f1ab58d998c3f1MMSMoReportResponse {
        /** @var N62b589527d7474f21f086ddb07e8698e9fcfbbe16400c91718f1ab58d998c3f1MMSMoReportResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/mms/1/inbox/reports',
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
            responses: [200 => N62b589527d7474f21f086ddb07e8698e9fcfbbe16400c91718f1ab58d998c3f1MMSMoReportResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
