<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    A1a8ff0e2d4e8815c87f131be18d5198cdc635a778df6b963f0f0a4b59822f94ExportRequestBody,
    A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095ExportResponseBody, ApiException,
    N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Peopleevents1ExportApi extends InfobipSDK
{
    public static function post(
        A1a8ff0e2d4e8815c87f131be18d5198cdc635a778df6b963f0f0a4b59822f94ExportRequestBody $body,
        ?Connector $connector = null,
    ): A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095ExportResponseBody {
        /** @var A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095ExportResponseBody $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/peopleevents/1/export',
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
            responses: [202 => A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095ExportResponseBody::class, 400 => N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByRequestId(
        string $requestId,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::DELETE,
            uri: '/peopleevents/1/export/{requestId}',
            path: new UriParams(['requestId' => $requestId]),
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
            responses: [202 => 'mixed', 400 => N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException::class, 409 => N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
