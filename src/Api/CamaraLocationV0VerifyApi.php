<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    CamaraDeviceLocationVerifyRequestDto, PlatformErrorResponse, VerifyDeviceLocationResponse200,
    VerifyDeviceLocationResponse303, VerifyDeviceLocationResponse400, VerifyDeviceLocationResponse404,
    VerifyDeviceLocationResponse422, VerifyDeviceLocationResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraLocationV0VerifyApi extends InfobipSDK
{
    public static function post(
        CamaraDeviceLocationVerifyRequestDto $body,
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
            responses: [200 => VerifyDeviceLocationResponse200::class, 303 => VerifyDeviceLocationResponse303::class, 400 => VerifyDeviceLocationResponse400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 404 => VerifyDeviceLocationResponse404::class, 422 => VerifyDeviceLocationResponse422::class, 500 => VerifyDeviceLocationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
