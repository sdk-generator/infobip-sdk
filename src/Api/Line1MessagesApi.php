<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineRequest,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ResponseEnvelopeMessageResponse3ea3befc3405f5ad
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Line1MessagesApi extends InfobipSDK
{
    public static function post(
        N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineRequest $body,
        ?Connector $connector = null,
    ): N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ResponseEnvelopeMessageResponse3ea3befc3405f5ad {
        /** @var N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ResponseEnvelopeMessageResponse3ea3befc3405f5ad $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/line/1/messages',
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
            responses: [200 => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ResponseEnvelopeMessageResponse3ea3befc3405f5ad::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
