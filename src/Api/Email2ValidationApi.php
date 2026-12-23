<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Febb9d147c03fd2fbfd3c2210892c186364d60568040914121c07343344b284bApiException,
    N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffValidationRequest,
    N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffValidationResponse
};
use \InfobipSDK\Enums\ValidateEmailAddressesContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Email2ValidationApi extends InfobipSDK
{
    public static function post(
        N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffValidationRequest|null $body = null,
        ?ValidateEmailAddressesContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffValidationResponse {
        $connector = self::connection($connector);
        /** @var N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffValidationResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/email/2/validation',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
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
            responses: [200 => ['application/json' => N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffValidationResponse::class, 'application/xml' => N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffValidationResponse::class], 400 => ['application/json' => Febb9d147c03fd2fbfd3c2210892c186364d60568040914121c07343344b284bApiException::class, 'application/xml' => Febb9d147c03fd2fbfd3c2210892c186364d60568040914121c07343344b284bApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
