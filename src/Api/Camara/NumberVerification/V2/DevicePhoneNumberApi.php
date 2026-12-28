<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Camara\NumberVerification\V2;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\DevicePhoneNumberResponseDto;
use \InfobipSDK\DTOs\Camara\NumberVerification\V2\DevicePhoneNumber\Get\{
    Response400, Response404, Response409, Response422, Response500
};
use \InfobipSDK\Headers\Camara\NumberVerification\V2\DevicePhoneNumber\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DevicePhoneNumberApi extends InfobipSDK
{
    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
    ): DevicePhoneNumberResponseDto {
        /** @var DevicePhoneNumberResponseDto $result */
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
            responses: [200 => DevicePhoneNumberResponseDto::class, 400 => Response400::class, 401 => stdClass::class, 403 => stdClass::class, 404 => Response404::class, 409 => Response409::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
