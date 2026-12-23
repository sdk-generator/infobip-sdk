<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095DefinitionsResponseBody, ApiException,
    N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Peopleevents1ExportDefinitionsApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095DefinitionsResponseBody {
        /** @var A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095DefinitionsResponseBody $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/peopleevents/1/export/definitions',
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
            responses: [200 => A389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095DefinitionsResponseBody::class, 400 => N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N4d8013f567a19c1659f9fa9ee91385e2997d2edc529631040fb843879960b1b6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
