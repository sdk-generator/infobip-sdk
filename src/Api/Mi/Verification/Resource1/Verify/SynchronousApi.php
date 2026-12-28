<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Mi\Verification\Resource1\Verify;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{PlatformErrorResponse, SmvVerifySynchronousRequestDto};
use \InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Synchronous\Post\{
    Response200, Response400, Response422, Response500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SynchronousApi extends InfobipSDK
{
    public static function post(
        SmvVerifySynchronousRequestDto $body,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/verification/1/verify/synchronous',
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
            responses: [200 => Response200::class, 400 => Response400::class, 401 => PlatformErrorResponse::class, 403 => PlatformErrorResponse::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
