<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, BulkStatusRequest, BulkStatusResponse2};
use \InfobipSDK\Enums\ManageSentBulksStatusContentType;
use \InfobipSDK\Query\BulkIdQuery2cd96447;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Tts3BulksStatusApi extends InfobipSDK
{
    public static function get(
        BulkIdQuery2cd96447 $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BulkStatusResponse2 {
        $connector = self::connection($connector);
        /** @var BulkStatusResponse2 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/tts/3/bulks/status',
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
            responses: [200 => ['application/json' => BulkStatusResponse2::class, 'application/xml' => BulkStatusResponse2::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        BulkIdQuery2cd96447 $query,
        BulkStatusRequest $body,
        ?ManageSentBulksStatusContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BulkStatusResponse2 {
        $connector = self::connection($connector);
        /** @var BulkStatusResponse2 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/tts/3/bulks/status',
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
            responses: [200 => ['application/json' => BulkStatusResponse2::class, 'application/xml' => BulkStatusResponse2::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
