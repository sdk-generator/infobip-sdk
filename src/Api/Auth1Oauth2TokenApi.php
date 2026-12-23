<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fOAuthApiException,
    B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fTokenRequest,
    B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fTokenResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Auth1Oauth2TokenApi extends InfobipSDK
{
    public static function post(
        B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fTokenRequest|null $body = null,
        ?Connector $connector = null,
    ): B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fTokenResponse {
        /** @var B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fTokenResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/auth/1/oauth2/token',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            auth: [],
            responses: [200 => B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fTokenResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fOAuthApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fOAuthApiException::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
