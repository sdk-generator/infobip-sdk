<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{NumberVerifyResponseDto, NumberVerifyV2RequestDto};
use \InfobipSDK\DTOs\Camara\NumberVerification\V2\Verify\Post\{
    Response400, Response404, Response409, Response422, Response500
};
use \InfobipSDK\Headers\XCorrelatorHeadersa5a1deda;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraNumberVerificationV2VerifyApi extends InfobipSDK
{
    public static function post(
        NumberVerifyV2RequestDto $body,
        XCorrelatorHeadersa5a1deda $headers = new XCorrelatorHeadersa5a1deda(),
        ?Connector $connector = null,
    ): NumberVerifyResponseDto {
        /** @var NumberVerifyResponseDto $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/number-verification/v2/verify',
            headers: $headers,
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
            responses: [200 => NumberVerifyResponseDto::class, 400 => Response400::class, 401 => stdClass::class, 403 => stdClass::class, 404 => Response404::class, 409 => Response409::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
