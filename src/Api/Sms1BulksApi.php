<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkRequest,
    N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkResponse,
    N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \InfobipSDK\Query\BulkIdQueryc92d9824;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms1BulksApi extends InfobipSDK
{
    public static function get(
        BulkIdQueryc92d9824 $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkResponse {
        $connector = self::connection($connector);
        /** @var N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/1/bulks',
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
            responses: [200 => ['application/json' => N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkResponse::class, 'application/xml' => N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        BulkIdQueryc92d9824 $query,
        N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkRequest $body,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkResponse {
        $connector = self::connection($connector);
        /** @var N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/sms/1/bulks',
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
            responses: [200 => ['application/json' => N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkResponse::class, 'application/xml' => N2e05f28ea1ad0c8ab6683b6adca8c2dc53bf0d4883946379aef59ba8417e5029BulkResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
