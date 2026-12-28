<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Mi\Verification\Resource1\ZeroRated;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{InitZeroRatedRequestDto, PlatformErrorResponse};
use \InfobipSDK\DTOs\Mi\Verification\Resource1\ZeroRated\Init\Post\{Response200, Response400, Response500};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InitApi extends InfobipSDK
{
    public static function post(
        InitZeroRatedRequestDto $body,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/verification/1/zero-rated/init',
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
            responses: [200 => Response200::class, 400 => Response400::class, 401 => PlatformErrorResponse::class, 403 => PlatformErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
