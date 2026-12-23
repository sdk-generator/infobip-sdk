<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aVoiceReportResponse,
    N31756dca18d13ab491063defb0eba5e91f72bccd700f710f44794c6f1df9c9eaApiException
};
use \InfobipSDK\Query\BulkIdLimitMessageIdQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Tts3ReportsApi extends InfobipSDK
{
    public static function get(
        ?BulkIdLimitMessageIdQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aVoiceReportResponse {
        $connector = self::connection($connector);
        /** @var N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aVoiceReportResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/tts/3/reports',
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
            responses: [200 => ['application/json' => N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aVoiceReportResponse::class, 'application/xml' => N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aVoiceReportResponse::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N31756dca18d13ab491063defb0eba5e91f72bccd700f710f44794c6f1df9c9eaApiException::class, 'application/xml' => N31756dca18d13ab491063defb0eba5e91f72bccd700f710f44794c6f1df9c9eaApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N31756dca18d13ab491063defb0eba5e91f72bccd700f710f44794c6f1df9c9eaApiException::class, 'application/xml' => N31756dca18d13ab491063defb0eba5e91f72bccd700f710f44794c6f1df9c9eaApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
