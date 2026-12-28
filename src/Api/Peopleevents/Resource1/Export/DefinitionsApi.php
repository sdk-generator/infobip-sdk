<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Peopleevents\Resource1\Export;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DefinitionsResponseBody, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DefinitionsApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): DefinitionsResponseBody {
        /** @var DefinitionsResponseBody $result */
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
            responses: [200 => DefinitionsResponseBody::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
