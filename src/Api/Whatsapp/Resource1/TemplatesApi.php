<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, TemplatesApiResponsePaginated};
use \InfobipSDK\Query\Whatsapp\Resource1\Templates\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TemplatesApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): TemplatesApiResponsePaginated {
        /** @var TemplatesApiResponsePaginated $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/templates',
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
            responses: [200 => TemplatesApiResponsePaginated::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
