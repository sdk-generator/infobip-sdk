<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B28487c847ed2327e816f04e75efdaf507ffcf1d938d91963e2ce7298453183fBulkStatusResponse,
    C8006fe0d154740d4f3e0ed89b54c9c54d35edf85894782dbfe7d9ae0ea23725UpdateStatusRequest,
    N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \InfobipSDK\Query\BulkIdQueryc92d9824;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms1BulksStatusApi extends InfobipSDK
{
    public static function get(
        BulkIdQueryc92d9824 $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): B28487c847ed2327e816f04e75efdaf507ffcf1d938d91963e2ce7298453183fBulkStatusResponse {
        $connector = self::connection($connector);
        /** @var B28487c847ed2327e816f04e75efdaf507ffcf1d938d91963e2ce7298453183fBulkStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/1/bulks/status',
            query: $query,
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
            responses: [200 => ['application/json' => B28487c847ed2327e816f04e75efdaf507ffcf1d938d91963e2ce7298453183fBulkStatusResponse::class, 'application/xml' => B28487c847ed2327e816f04e75efdaf507ffcf1d938d91963e2ce7298453183fBulkStatusResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        BulkIdQueryc92d9824 $query,
        C8006fe0d154740d4f3e0ed89b54c9c54d35edf85894782dbfe7d9ae0ea23725UpdateStatusRequest $body,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): B28487c847ed2327e816f04e75efdaf507ffcf1d938d91963e2ce7298453183fBulkStatusResponse {
        $connector = self::connection($connector);
        /** @var B28487c847ed2327e816f04e75efdaf507ffcf1d938d91963e2ce7298453183fBulkStatusResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/sms/1/bulks/status',
            query: $query,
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
            responses: [200 => ['application/json' => B28487c847ed2327e816f04e75efdaf507ffcf1d938d91963e2ce7298453183fBulkStatusResponse::class, 'application/xml' => B28487c847ed2327e816f04e75efdaf507ffcf1d938d91963e2ce7298453183fBulkStatusResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
