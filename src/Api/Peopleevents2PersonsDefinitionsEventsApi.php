<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventResourceResponse,
    Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864EventResourceRequest
};
use \InfobipSDK\Enums\SendCustomEventsContentType;
use \InfobipSDK\Path\DefinitionIdPersonIdPath;
use \InfobipSDK\Query\SendCustomEventQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Peopleevents2PersonsDefinitionsEventsApi extends InfobipSDK
{
    public static function postByPersonIdAndDefinitionId(
        DefinitionIdPersonIdPath $path,
        SendCustomEventQuery $query,
        Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864EventResourceRequest|null $body = null,
        ?SendCustomEventsContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventResourceResponse {
        $connector = self::connection($connector);
        /** @var B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/peopleevents/2/persons/{personId}/definitions/{definitionId}/events',
            path: $path,
            query: $query,
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'Basic' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [201 => ['application/json' => B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventResourceResponse::class, 'text/plain' => B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventResourceResponse::class, 'text/json' => B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventResourceResponse::class], 400 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, text/plain, text/json'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
