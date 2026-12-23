<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{NumberVerifyRequestDto, NumberVerifyResponseDto};
use \InfobipSDK\DTOs\Camara\NumberVerification\V0\Verify\Post\{
    Response400, Response404, Response409, Response422, Response500
};
use \InfobipSDK\Headers\XCorrelatorHeaders5490614e;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraNumberVerificationV0VerifyApi extends InfobipSDK
{
    public static function post(
        NumberVerifyRequestDto $body,
        XCorrelatorHeaders5490614e $headers = new XCorrelatorHeaders5490614e(),
        ?Connector $connector = null,
    ): NumberVerifyResponseDto {
        /** @var NumberVerifyResponseDto $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/number-verification/v0/verify',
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
