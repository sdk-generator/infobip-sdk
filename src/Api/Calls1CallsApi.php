<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779eCallRequest,
    N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallPage
};
use \InfobipSDK\Query\ApplicationIdBulkIdCallsConfigurationIdConferenceIdDialogIdDirectionFromPageSizeStartTimeAfterStatusToTypeQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Calls1CallsApi extends InfobipSDK
{
    public static function get(
        ?ApplicationIdBulkIdCallsConfigurationIdConferenceIdDialogIdDirectionFromPageSizeStartTimeAfterStatusToTypeQuery $query = null,
        ?Connector $connector = null,
    ): N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallPage {
        /** @var N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/calls',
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
            responses: [200 => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallPage::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779eCallRequest $body,
        ?Connector $connector = null,
    ): N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall {
        /** @var N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/calls',
            body: $body,
            contentType: 'application/json',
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
            responses: [201 => N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCallId(
        string $callId,
        ?Connector $connector = null,
    ): N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall {
        /** @var N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/calls/{callId}',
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
            responses: [200 => N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
