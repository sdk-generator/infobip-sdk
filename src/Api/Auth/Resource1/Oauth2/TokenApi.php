<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Auth\Resource1\Oauth2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, OAuthApiException, TokenRequest, TokenResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TokenApi extends InfobipSDK
{
    public static function post(
        TokenRequest|null $body = null,
        ?Connector $connector = null,
    ): TokenResponse {
        /** @var TokenResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/auth/1/oauth2/token',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            auth: [],
            responses: [200 => TokenResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => OAuthApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => OAuthApiException::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
