<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Webrtc\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, TokenRequestModel, TokenResponseModel};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TokenApi extends InfobipSDK
{
    public static function post(
        TokenRequestModel $body,
        ?Connector $connector = null,
    ): TokenResponseModel {
        /** @var TokenResponseModel $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/webrtc/1/token',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => TokenResponseModel::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
