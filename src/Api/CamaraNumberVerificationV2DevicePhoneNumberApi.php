<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeDevicePhoneNumberResponseDto,
    RetrieveNumberResponse400, RetrieveNumberResponse404, RetrieveNumberResponse409, RetrieveNumberResponse422,
    RetrieveNumberResponse500
};
use \InfobipSDK\Headers\XCorrelatorHeadersdb59f541;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraNumberVerificationV2DevicePhoneNumberApi extends InfobipSDK
{
    public static function get(
        XCorrelatorHeadersdb59f541 $headers = new XCorrelatorHeadersdb59f541(),
        ?Connector $connector = null,
    ): C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeDevicePhoneNumberResponseDto {
        /** @var C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeDevicePhoneNumberResponseDto $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/camara/number-verification/v2/device-phone-number',
            headers: $headers,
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
            responses: [200 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeDevicePhoneNumberResponseDto::class, 400 => RetrieveNumberResponse400::class, 401 => stdClass::class, 403 => stdClass::class, 404 => RetrieveNumberResponse404::class, 409 => RetrieveNumberResponse409::class, 422 => RetrieveNumberResponse422::class, 500 => RetrieveNumberResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
