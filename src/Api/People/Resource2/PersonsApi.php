<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\People\ApiException as PeopleApiException;
use \InfobipSDK\DTOs\People\Resource2\Persons\{Patch, Post, Put};
use \InfobipSDK\DTOs\People\Resource2\Persons\Get\Response200;
use \InfobipSDK\DTOs\People\Resource2\Persons\Patch\Response200 as PatchResponse200;
use \InfobipSDK\DTOs\People\Resource2\Persons\Post\Response200 as PostResponse200;
use \InfobipSDK\DTOs\People\Resource2\Persons\Put\Response200 as PutResponse200;
use \InfobipSDK\Enums\People\Resource2\Persons\Post\ContentType;
use \InfobipSDK\Enums\People\Resource2\Persons\Put\ContentType as PutContentType;
use \InfobipSDK\Query\People\Resource2\Persons\{Delete, Get, Patch as PersonsPatch, Put as PersonsPut};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class PersonsApi extends InfobipSDK
{
    public static function delete(
        ?Delete $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/people/2/persons',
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
            responses: [200 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function get(
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/people/2/persons',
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
            responses: [200 => ['application/json' => Response200::class, 'application/xml' => Response200::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        Patch|null $body = null,
        ?PersonsPatch $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PatchResponse200 {
        $connector = self::connection($connector);
        /** @var PatchResponse200 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/people/2/persons',
            query: $query,
            body: $body,
            contentType: 'application/json',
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
            responses: [200 => ['application/json' => PatchResponse200::class, 'application/xml' => PatchResponse200::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PostResponse200 {
        $connector = self::connection($connector);
        /** @var PostResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/people/2/persons',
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
            responses: [200 => ['application/json' => PostResponse200::class, 'application/xml' => PostResponse200::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        Put|null $body = null,
        ?PersonsPut $query = null,
        ?PutContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PutResponse200 {
        $connector = self::connection($connector);
        /** @var PutResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/people/2/persons',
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
            responses: [200 => ['application/json' => PutResponse200::class, 'application/xml' => PutResponse200::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
