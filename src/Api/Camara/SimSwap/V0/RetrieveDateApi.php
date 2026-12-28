<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Camara\SimSwap\V0;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{CamaraSimSwapRetrieveDateRequestDto, CamaraSimSwapRetrieveDateResponseDto, PlatformErrorResponse};
use \InfobipSDK\DTOs\Camara\SimSwap\V0\RetrieveDate\Post\{Response400, Response404, Response422, Response500};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RetrieveDateApi extends InfobipSDK
{
    public static function post(
        CamaraSimSwapRetrieveDateRequestDto $body,
        ?Connector $connector = null,
    ): CamaraSimSwapRetrieveDateResponseDto {
        /** @var CamaraSimSwapRetrieveDateResponseDto $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/sim-swap/v0/retrieve-date',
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
            responses: [200 => CamaraSimSwapRetrieveDateResponseDto::class, 400 => Response400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
