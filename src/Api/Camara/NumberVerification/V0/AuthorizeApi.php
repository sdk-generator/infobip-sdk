<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Camara\NumberVerification\V0;

use \Closure;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\Camara\NumberVerification\V0\Authorize\Get\{Response400, Response500};
use \InfobipSDK\Headers\Camara\NumberVerification\V0\Authorize\Get\Response302;
use \InfobipSDK\Query\Camara\NumberVerification\V0\Authorize\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AuthorizeApi extends InfobipSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response302::fromResponse() HTTP 302
     */
    public static function get(
        Get $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): stdClass|null {
        /** @var stdClass|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/camara/number-verification/v0/authorize',
            query: $query,
            auth: [],
            responses: [302 => stdClass::class, 400 => Response400::class, 401 => stdClass::class, 500 => Response500::class, '2XX' => null],
            onResponse: $onResponse,
            connector: self::connection($connector),
        );
        return $result;
    }
}
