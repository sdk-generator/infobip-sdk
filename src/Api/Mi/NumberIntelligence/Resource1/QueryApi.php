<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Mi\NumberIntelligence\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{NiQueryRequestDto, PlatformErrorResponse};
use \InfobipSDK\DTOs\Mi\NumberIntelligence\Resource1\Query\Post\{Response200, Response400, Response422, Response500};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class QueryApi extends InfobipSDK
{
    public static function post(
        NiQueryRequestDto $body,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/number-intelligence/1/query',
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
            responses: [200 => Response200::class, 400 => Response400::class, 401 => PlatformErrorResponse::class, 403 => PlatformErrorResponse::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
