<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, OmniAdvancedRequest, OmniResponse};
use \InfobipSDK\Enums\SendOmniFailoverMessageContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Omni1AdvancedApi extends InfobipSDK
{
    public static function post(
        OmniAdvancedRequest $body,
        ?SendOmniFailoverMessageContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): OmniResponse {
        $connector = self::connection($connector);
        /** @var OmniResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/omni/1/advanced',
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
            responses: [200 => ['application/json' => OmniResponse::class, 'application/xml' => OmniResponse::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
