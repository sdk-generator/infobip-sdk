<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, BulkStatusResponse3, UpdateStatusRequest};
use \InfobipSDK\Enums\UpdateScheduledSmsMessagesStatusContentType;
use \InfobipSDK\Query\BulkIdQueryc92d9824;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms1BulksStatusApi extends InfobipSDK
{
    public static function get(
        BulkIdQueryc92d9824 $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BulkStatusResponse3 {
        $connector = self::connection($connector);
        /** @var BulkStatusResponse3 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/1/bulks/status',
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
            responses: [200 => ['application/json' => BulkStatusResponse3::class, 'application/xml' => BulkStatusResponse3::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        BulkIdQueryc92d9824 $query,
        UpdateStatusRequest $body,
        ?UpdateScheduledSmsMessagesStatusContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BulkStatusResponse3 {
        $connector = self::connection($connector);
        /** @var BulkStatusResponse3 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/sms/1/bulks/status',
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
            responses: [200 => ['application/json' => BulkStatusResponse3::class, 'application/xml' => BulkStatusResponse3::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
