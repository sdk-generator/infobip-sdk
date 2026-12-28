<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Sms\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, WhatsappApiException};
use \InfobipSDK\DTOs\Sms\Resource1\Bulks\Get\BulkResponse;
use \InfobipSDK\DTOs\Sms\Resource1\Bulks\Put\BulkRequest;
use \InfobipSDK\Enums\Sms\Resource1\Bulks\Put\ContentType;
use \InfobipSDK\Query\Sms\Resource1\Bulks\{Get, Put};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class BulksApi extends InfobipSDK
{
    public static function get(
        Get $query,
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
            responses: [200 => ['application/json' => BulkResponse::class, 'application/xml' => BulkResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        Put $query,
        BulkRequest $body,
        ?ContentType $contentType = null,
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
            responses: [200 => ['application/json' => BulkResponse::class, 'application/xml' => BulkResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
