<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Rcs\Resource1\Senders\BySenderName;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiError, CreateRcsTestNumberApiRequest, RcsTestNumber, RcsTestNumberPageResponse,
    RcsTestNumberRequestAcceptedResponse, UpdateRcsTestNumberPrimaryApiRequest
};
use \InfobipSDK\Path\Rcs\Resource1\Senders\BySenderName\TestNumbers\ByTestNumber;
use \InfobipSDK\Query\Rcs\Resource1\Senders\BySenderName\TestNumbers\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TestNumbersApi extends InfobipSDK
{
    public static function getBySenderName(
        string $senderName,
        ?Get $query = null,
        ?Connector $connector = null,
    ): RcsTestNumberPageResponse {
        /** @var RcsTestNumberPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rcs/1/senders/{senderName}/test-numbers',
            path: new UriParams(['senderName' => $senderName]),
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
            responses: [200 => RcsTestNumberPageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySenderName(
        string $senderName,
        CreateRcsTestNumberApiRequest $body,
        ?Connector $connector = null,
    ): RcsTestNumberRequestAcceptedResponse {
        /** @var RcsTestNumberRequestAcceptedResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rcs/1/senders/{senderName}/test-numbers',
            path: new UriParams(['senderName' => $senderName]),
            body: $body,
            contentType: 'application/json',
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
            responses: [202 => RcsTestNumberRequestAcceptedResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 409 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySenderNameAndTestNumber(
        ByTestNumber $path,
        ?Connector $connector = null,
    ): RcsTestNumber {
        /** @var RcsTestNumber $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rcs/1/senders/{senderName}/test-numbers/{testNumber}',
            path: $path,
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
            responses: [200 => RcsTestNumber::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchBySenderNameAndTestNumber(
        ByTestNumber $path,
        UpdateRcsTestNumberPrimaryApiRequest $body,
        ?Connector $connector = null,
    ): RcsTestNumber {
        /** @var RcsTestNumber $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/rcs/1/senders/{senderName}/test-numbers/{testNumber}',
            path: $path,
            body: $body,
            contentType: 'application/json',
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
            responses: [202 => RcsTestNumber::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
