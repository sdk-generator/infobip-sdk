<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Auth\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, CreateSessionRequest, Session};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SessionApi extends InfobipSDK
{
    public static function delete(
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/auth/1/session',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
            ],
            responses: [200 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function post(
        CreateSessionRequest $body,
        ?Connector $connector = null,
    ): Session {
        /** @var Session $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/auth/1/session',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => Session::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
