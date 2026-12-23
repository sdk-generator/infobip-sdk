<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9CreatedSessionResponse,
    N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9GetSessionResponse,
    N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9VerificationSessionRequest
};
use \InfobipSDK\Headers\XSessionIdHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Biometrics1VerificationSessionsApi extends InfobipSDK
{
    public static function delete(
        XSessionIdHeaders $headers = new XSessionIdHeaders(),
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
        XSessionIdHeaders $headers = new XSessionIdHeaders(),
        ?Connector $connector = null,
    ): N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9GetSessionResponse {
        /** @var N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9GetSessionResponse $result */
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
            responses: [200 => N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9GetSessionResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9VerificationSessionRequest $body,
        ?Connector $connector = null,
    ): N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9CreatedSessionResponse {
        /** @var N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9CreatedSessionResponse $result */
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
            responses: [200 => N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9CreatedSessionResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
