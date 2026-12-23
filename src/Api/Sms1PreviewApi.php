<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B888d833f5e2077036527211f9d9a5502285e1c742cd8459a9d3ad85cb1fa1f5PreviewResponse,
    N01e84c3b4dd6fb6c49761ac60f0bbc50e5117905a6beb7547645113e59aaeb46PreviewRequest,
    N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms1PreviewApi extends InfobipSDK
{
    public static function post(
        N01e84c3b4dd6fb6c49761ac60f0bbc50e5117905a6beb7547645113e59aaeb46PreviewRequest $body,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): B888d833f5e2077036527211f9d9a5502285e1c742cd8459a9d3ad85cb1fa1f5PreviewResponse {
        $connector = self::connection($connector);
        /** @var B888d833f5e2077036527211f9d9a5502285e1c742cd8459a9d3ad85cb1fa1f5PreviewResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/sms/1/preview',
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
            responses: [200 => ['application/json' => B888d833f5e2077036527211f9d9a5502285e1c742cd8459a9d3ad85cb1fa1f5PreviewResponse::class, 'application/xml' => B888d833f5e2077036527211f9d9a5502285e1c742cd8459a9d3ad85cb1fa1f5PreviewResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
