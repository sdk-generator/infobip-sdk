<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiError, ApiException, CallRoutingRecordingApiResponse, CallRoutingRecordingPage, RecordingNotFoundException
};
use \InfobipSDK\Query\{DeleteByCorrelationIdQuery, SearchCallRoutingRecordingQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Callrouting1RecordingsApi extends InfobipSDK
{
    public static function delete(
        DeleteByCorrelationIdQuery $query,
        ?Connector $connector = null,
    ): CallRoutingRecordingApiResponse {
        /** @var CallRoutingRecordingApiResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/callrouting/1/recordings',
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
            responses: [200 => CallRoutingRecordingApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => RecordingNotFoundException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function get(
        ?SearchCallRoutingRecordingQuery $query = null,
        ?Connector $connector = null,
    ): CallRoutingRecordingPage {
        /** @var CallRoutingRecordingPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/callrouting/1/recordings',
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
            responses: [200 => CallRoutingRecordingPage::class, 400 => ApiError::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
