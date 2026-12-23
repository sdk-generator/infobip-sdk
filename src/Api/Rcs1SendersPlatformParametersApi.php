<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913EditPlatformParametersApiRequest,
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderRequestAcceptedResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Rcs1SendersPlatformParametersApi extends InfobipSDK
{
    public static function patchBySenderName(
        string $senderName,
        C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913EditPlatformParametersApiRequest $body,
        ?Connector $connector = null,
    ): C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderRequestAcceptedResponse {
        /** @var C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderRequestAcceptedResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/rcs/1/senders/{senderName}/platform-parameters',
            path: new UriParams(['senderName' => $senderName]),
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
            responses: [202 => C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderRequestAcceptedResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 409 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
