<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Peopleevents\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\EventDefinitionResourceArray;
use \InfobipSDK\DTOs\{
    ApiException, EventDefinitionCreateResource, EventDefinitionResource, EventDefinitionUpdateResource
};
use \InfobipSDK\Enums\Peopleevents\Resource2\Definitions\ByDefinitionId\Post\ContentType as PostContentType;
use \InfobipSDK\Enums\Peopleevents\Resource2\Definitions\Post\ContentType;
use \InfobipSDK\Query\Peopleevents\Resource2\Definitions\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class DefinitionsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): EventDefinitionResourceArray {
        $connector = self::connection($connector);
        /** @var EventDefinitionResourceArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/peopleevents/2/definitions',
            query: $query,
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
            responses: [200 => ['application/json' => EventDefinitionResourceArray::class, 'text/json' => EventDefinitionResourceArray::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, text/json'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        EventDefinitionCreateResource $body,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): EventDefinitionResource {
        $connector = self::connection($connector);
        /** @var EventDefinitionResource $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/peopleevents/2/definitions',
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
            responses: [201 => ['application/json' => EventDefinitionResource::class, 'text/json' => EventDefinitionResource::class], 400 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 409 => null, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, text/json'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByDefinitionId(
        string $definitionId,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): EventDefinitionResource {
        $connector = self::connection($connector);
        /** @var EventDefinitionResource $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/peopleevents/2/definitions/{definitionId}',
            path: new UriParams(['definitionId' => $definitionId]),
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
            responses: [200 => ['application/json' => EventDefinitionResource::class, 'text/json' => EventDefinitionResource::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, text/json'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByDefinitionId(
        string $definitionId,
        EventDefinitionUpdateResource $body,
        ?PostContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): EventDefinitionResource {
        $connector = self::connection($connector);
        /** @var EventDefinitionResource $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/peopleevents/2/definitions/{definitionId}',
            path: new UriParams(['definitionId' => $definitionId]),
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
            responses: [200 => ['application/json' => EventDefinitionResource::class, 'text/json' => EventDefinitionResource::class], 400 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, text/json'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
