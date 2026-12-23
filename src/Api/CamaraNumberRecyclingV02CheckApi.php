<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraNumberRecyclingCheckRequestDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    NumberRecyclingCheckResponse200, NumberRecyclingCheckResponse400, NumberRecyclingCheckResponse404,
    NumberRecyclingCheckResponse422, NumberRecyclingCheckResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraNumberRecyclingV02CheckApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraNumberRecyclingCheckRequestDto $body,
        ?Connector $connector = null,
    ): NumberRecyclingCheckResponse200 {
        /** @var NumberRecyclingCheckResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/number-recycling/v0.2/check',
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
            responses: [200 => NumberRecyclingCheckResponse200::class, 400 => NumberRecyclingCheckResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => stdClass::class, 404 => NumberRecyclingCheckResponse404::class, 422 => NumberRecyclingCheckResponse422::class, 500 => NumberRecyclingCheckResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
