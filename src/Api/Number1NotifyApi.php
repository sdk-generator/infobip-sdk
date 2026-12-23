<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcNotifyRequest,
    N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcResponseAsync,
    N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Number1NotifyApi extends InfobipSDK
{
    public static function post(
        N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcNotifyRequest|null $body = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcResponseAsync {
        $connector = self::connection($connector);
        /** @var N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcResponseAsync $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number/1/notify',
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
            responses: [200 => ['application/json' => N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcResponseAsync::class, 'application/xml' => N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcResponseAsync::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
