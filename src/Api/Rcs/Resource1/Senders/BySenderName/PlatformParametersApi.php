<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Rcs\Resource1\Senders\BySenderName;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, EditPlatformParametersApiRequest, RcsSenderRequestAcceptedResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PlatformParametersApi extends InfobipSDK
{
    public static function patchBySenderName(
        string $senderName,
        EditPlatformParametersApiRequest $body,
        ?Connector $connector = null,
    ): RcsSenderRequestAcceptedResponse {
        /** @var RcsSenderRequestAcceptedResponse $result */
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
            responses: [202 => RcsSenderRequestAcceptedResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 409 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
