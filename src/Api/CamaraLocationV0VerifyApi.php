<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraDeviceLocationVerifyRequestDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    VerifyDeviceLocationResponse200, VerifyDeviceLocationResponse303, VerifyDeviceLocationResponse400,
    VerifyDeviceLocationResponse404, VerifyDeviceLocationResponse422, VerifyDeviceLocationResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraLocationV0VerifyApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraDeviceLocationVerifyRequestDto $body,
        ?Connector $connector = null,
    ): VerifyDeviceLocationResponse200|VerifyDeviceLocationResponse303 {
        /** @var VerifyDeviceLocationResponse200|VerifyDeviceLocationResponse303 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/location/v0/verify',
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
            responses: [200 => VerifyDeviceLocationResponse200::class, 303 => VerifyDeviceLocationResponse303::class, 400 => VerifyDeviceLocationResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => stdClass::class, 404 => VerifyDeviceLocationResponse404::class, 422 => VerifyDeviceLocationResponse422::class, 500 => VerifyDeviceLocationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
