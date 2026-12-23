<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCallLog,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallLogPage
};
use \InfobipSDK\Query\ApplicationIdBulkIdCallsConfigurationIdConferenceIdDialogIdDirectionFromPageSizeStartTimeAfterStatusToTypeQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Calls1CallsHistoryApi extends InfobipSDK
{
    public static function get(
        ?ApplicationIdBulkIdCallsConfigurationIdConferenceIdDialogIdDirectionFromPageSizeStartTimeAfterStatusToTypeQuery $query = null,
        ?Connector $connector = null,
    ): N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallLogPage {
        /** @var N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallLogPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/calls/history',
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallLogPage::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCallId(
        string $callId,
        ?Connector $connector = null,
    ): N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCallLog {
        /** @var N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCallLog $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/calls/{callId}/history',
            path: new UriParams(['callId' => $callId]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCallLog::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
