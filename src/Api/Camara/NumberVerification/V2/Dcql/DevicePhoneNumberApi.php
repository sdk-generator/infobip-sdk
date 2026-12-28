<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Camara\NumberVerification\V2\Dcql;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{DcqlUseCaseRequestDto, PlatformErrorResponse};
use \InfobipSDK\DTOs\Camara\NumberVerification\V2\Dcql\DevicePhoneNumber\Post\{Response400, Response422, Response500};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DevicePhoneNumberApi extends InfobipSDK
{
    public static function post(
        DcqlUseCaseRequestDto $body,
        ?Connector $connector = null,
    ): stdClass {
        /** @var stdClass $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/number-verification/v2/dcql/device-phone-number',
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
            responses: [200 => stdClass::class, 400 => Response400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
