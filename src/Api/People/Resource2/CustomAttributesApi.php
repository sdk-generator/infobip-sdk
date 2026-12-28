<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\People\ApiException as PeopleApiException;
use \InfobipSDK\DTOs\People\Resource2\CustomAttributes\Post;
use \InfobipSDK\DTOs\People\Resource2\CustomAttributes\ByName\Get\Response200 as GetResponse200;
use \InfobipSDK\DTOs\People\Resource2\CustomAttributes\Get\Response200;
use \InfobipSDK\DTOs\People\Resource2\CustomAttributes\Post\Response200 as PostResponse200;
use \InfobipSDK\Enums\People\Resource2\CustomAttributes\Post\ContentType;
use \InfobipSDK\Query\People\Resource2\CustomAttributes\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class CustomAttributesApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/people/2/customAttributes',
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
            uri: '/people/2/customAttributes',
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

    public static function deleteByName(
        string $name,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): string {
        $connector = self::connection($connector);
        /** @var string $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/people/2/customAttributes/{name}',
            path: new UriParams(['name' => $name]),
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
            responses: [200 => ['application/json' => 'string', 'application/xml' => 'string'], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByName(
        string $name,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetResponse200 {
        $connector = self::connection($connector);
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/people/2/customAttributes/{name}',
            path: new UriParams(['name' => $name]),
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
            responses: [200 => ['application/json' => GetResponse200::class, 'application/xml' => GetResponse200::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
