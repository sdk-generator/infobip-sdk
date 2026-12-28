<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Tts\Resource3\Bulks;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, BulkStatusRequest, WhatsappApiException};
use \InfobipSDK\DTOs\Tts\Resource3\Bulks\Status\Get\BulkStatusResponse;
use \InfobipSDK\Enums\Tts\Resource3\Bulks\Status\Put\ContentType;
use \InfobipSDK\Query\Tts\Resource3\Bulks\Status\{Get, Put};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class StatusApi extends InfobipSDK
{
    public static function get(
        Get $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BulkStatusResponse {
        $connector = self::connection($connector);
        /** @var BulkStatusResponse $result */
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
            responses: [200 => ['application/json' => BulkStatusResponse::class, 'application/xml' => BulkStatusResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        Put $query,
        BulkStatusRequest $body,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BulkStatusResponse {
        $connector = self::connection($connector);
        /** @var BulkStatusResponse $result */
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
            responses: [200 => ['application/json' => BulkStatusResponse::class, 'application/xml' => BulkStatusResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
