<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapRetrieveDateRequestDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapRetrieveDateResponseDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    SimSwapRetrieveDateResponse400, SimSwapRetrieveDateResponse404, SimSwapRetrieveDateResponse422,
    SimSwapRetrieveDateResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraSimSwapV0RetrieveDateApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapRetrieveDateRequestDto $body,
        ?Connector $connector = null,
    ): C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapRetrieveDateResponseDto {
        /** @var C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapRetrieveDateResponseDto $result */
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
            responses: [200 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapRetrieveDateResponseDto::class, 400 => SimSwapRetrieveDateResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => stdClass::class, 404 => SimSwapRetrieveDateResponse404::class, 422 => SimSwapRetrieveDateResponse422::class, 500 => SimSwapRetrieveDateResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
