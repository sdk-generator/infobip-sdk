<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    CamaraSimSwapCheckRequestDto, CamaraSimSwapCheckResponseDto, PlatformErrorResponse, SimSwapCheckResponse400,
    SimSwapCheckResponse404, SimSwapCheckResponse422, SimSwapCheckResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraSimSwapV0CheckApi extends InfobipSDK
{
    public static function post(
        CamaraSimSwapCheckRequestDto $body,
        ?Connector $connector = null,
    ): CamaraSimSwapCheckResponseDto {
        /** @var CamaraSimSwapCheckResponseDto $result */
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
            responses: [200 => CamaraSimSwapCheckResponseDto::class, 400 => SimSwapCheckResponse400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 404 => SimSwapCheckResponse404::class, 422 => SimSwapCheckResponse422::class, 500 => SimSwapCheckResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
