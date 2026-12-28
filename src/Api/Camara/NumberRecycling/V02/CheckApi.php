<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Camara\NumberRecycling\V02;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{CamaraNumberRecyclingCheckRequestDto, PlatformErrorResponse};
use \InfobipSDK\DTOs\Camara\NumberRecycling\V02\Check\Post\{
    Response200, Response400, Response404, Response422, Response500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CheckApi extends InfobipSDK
{
    public static function post(
        CamaraNumberRecyclingCheckRequestDto $body,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 400 => Response400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
