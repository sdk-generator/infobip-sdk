<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095StatusResponseBody, ApiException,
    N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Peopleevents1ExportStatusApi extends InfobipSDK
{
    public static function getByRequestId(
        string $requestId,
        ?Connector $connector = null,
    ): A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095StatusResponseBody {
        /** @var A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095StatusResponseBody $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/peopleevents/1/export/status/{requestId}',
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
            responses: [200 => A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095StatusResponseBody::class, 400 => N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
