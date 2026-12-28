<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Biometrics\Resource1\Verification;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, CreatedSessionResponse, GetSessionResponse, VerificationSessionRequest};
use \InfobipSDK\Headers\Biometrics\Resource1\Verification\Sessions\{Delete, Get};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SessionsApi extends InfobipSDK
{
    public static function delete(
        Delete $headers = new Delete(),
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/biometrics/1/verification/sessions',
            headers: $headers,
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function get(
        Get $headers = new Get(),
        ?Connector $connector = null,
    ): GetSessionResponse {
        /** @var GetSessionResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/biometrics/1/verification/sessions',
            headers: $headers,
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
            responses: [200 => GetSessionResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        VerificationSessionRequest $body,
        ?Connector $connector = null,
    ): CreatedSessionResponse {
        /** @var CreatedSessionResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/biometrics/1/verification/sessions',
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
            responses: [200 => CreatedSessionResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
