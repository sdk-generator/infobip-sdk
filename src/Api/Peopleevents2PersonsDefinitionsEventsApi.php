<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, EventResourceRequest, EventResourceResponse};
use \InfobipSDK\Enums\Peopleevents\Resource2\Persons\ByPersonId\Definitions\ByDefinitionId\Events\PostContentType;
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
        EventResourceRequest|null $body = null,
        ?PostContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): EventResourceResponse {
        $connector = self::connection($connector);
        /** @var EventResourceResponse $result */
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
            responses: [201 => ['application/json' => EventResourceResponse::class, 'text/plain' => EventResourceResponse::class, 'text/json' => EventResourceResponse::class], 400 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, text/plain, text/json'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
