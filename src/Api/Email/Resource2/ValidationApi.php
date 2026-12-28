<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ValidationRequest, ValidationResponse, WhatsappApiException};
use \InfobipSDK\Enums\Email\Resource2\Validation\Post\ContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class ValidationApi extends InfobipSDK
{
    public static function post(
        ValidationRequest|null $body = null,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): ValidationResponse {
        $connector = self::connection($connector);
        /** @var ValidationResponse $result */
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
            responses: [200 => ['application/json' => ValidationResponse::class, 'application/xml' => ValidationResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
