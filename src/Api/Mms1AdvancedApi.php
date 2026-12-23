<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9MmsAdvancedRequest,
    Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9SendResult,
    N8c0d480c425c41d88986e9a339e209ff8333292c731a8b410c00a517bc3a95fbApiException
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Mms1AdvancedApi extends InfobipSDK
{
    public static function post(
        Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9MmsAdvancedRequest $body,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9SendResult {
        $connector = self::connection($connector);
        /** @var Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9SendResult $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mms/1/advanced',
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
            responses: [200 => ['application/json' => Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9SendResult::class, 'application/xml' => Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9SendResult::class], 400 => ['application/json' => N8c0d480c425c41d88986e9a339e209ff8333292c731a8b410c00a517bc3a95fbApiException::class, 'application/xml' => N8c0d480c425c41d88986e9a339e209ff8333292c731a8b410c00a517bc3a95fbApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
