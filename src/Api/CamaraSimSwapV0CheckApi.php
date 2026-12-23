<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapCheckRequestDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapCheckResponseDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse, SimSwapCheckResponse400,
    SimSwapCheckResponse404, SimSwapCheckResponse422, SimSwapCheckResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraSimSwapV0CheckApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapCheckRequestDto $body,
        ?Connector $connector = null,
    ): C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapCheckResponseDto {
        /** @var C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapCheckResponseDto $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/sim-swap/v0/check',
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
            responses: [200 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraSimSwapCheckResponseDto::class, 400 => SimSwapCheckResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => stdClass::class, 404 => SimSwapCheckResponse404::class, 422 => SimSwapCheckResponse422::class, 500 => SimSwapCheckResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
