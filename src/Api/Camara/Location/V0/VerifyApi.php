<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Camara\Location\V0;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{CamaraDeviceLocationVerifyRequestDto, PlatformErrorResponse};
use \InfobipSDK\DTOs\Camara\Location\V0\Verify\Post\{
    Response200, Response303, Response400, Response404, Response422, Response500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VerifyApi extends InfobipSDK
{
    public static function post(
        CamaraDeviceLocationVerifyRequestDto $body,
        ?Connector $connector = null,
    ): Response200|Response303 {
        /** @var Response200|Response303 $result */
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
            responses: [200 => Response200::class, 303 => Response303::class, 400 => Response400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
