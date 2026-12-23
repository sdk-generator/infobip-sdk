<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, BulkRequest, BulkResponse};
use \InfobipSDK\Enums\RescheduleSmsMessagesContentType;
use \InfobipSDK\Query\BulkIdQueryc92d9824;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms1BulksApi extends InfobipSDK
{
    public static function get(
        BulkIdQueryc92d9824 $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BulkResponse {
        $connector = self::connection($connector);
        /** @var BulkResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/1/bulks',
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
            responses: [200 => ['application/json' => BulkResponse::class, 'application/xml' => BulkResponse::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        BulkIdQueryc92d9824 $query,
        BulkRequest $body,
        ?RescheduleSmsMessagesContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BulkResponse {
        $connector = self::connection($connector);
        /** @var BulkResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/sms/1/bulks',
            query: $query,
            body: $body,
            contentType: $contentType->value ?? 'application/json',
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
            responses: [200 => ['application/json' => BulkResponse::class, 'application/xml' => BulkResponse::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
