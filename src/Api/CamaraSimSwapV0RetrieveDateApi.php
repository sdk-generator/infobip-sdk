<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    CamaraSimSwapRetrieveDateRequestDto, CamaraSimSwapRetrieveDateResponseDto, PlatformErrorResponse,
    SimSwapRetrieveDateResponse400, SimSwapRetrieveDateResponse404, SimSwapRetrieveDateResponse422,
    SimSwapRetrieveDateResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraSimSwapV0RetrieveDateApi extends InfobipSDK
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
            responses: [200 => CamaraSimSwapRetrieveDateResponseDto::class, 400 => SimSwapRetrieveDateResponse400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 404 => SimSwapRetrieveDateResponse404::class, 422 => SimSwapRetrieveDateResponse422::class, 500 => SimSwapRetrieveDateResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
