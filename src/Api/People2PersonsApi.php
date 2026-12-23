<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, CreateANewPersonBody, CreateANewPersonResponse200, CreateANewPersonResponse2002,
    GetASinglePersonOrAListOfPeopleResponse200, GetASinglePersonOrAListOfPeopleResponse2002,
    N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException, PartialPersonUpdateBody,
    PartialPersonUpdateResponse200, PartialPersonUpdateResponse2002, UpdateAPersonBody, UpdateAPersonResponse200,
    UpdateAPersonResponse2002
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \InfobipSDK\Query\{GetASinglePersonOrAListOfPeopleQuery, IdentifierSenderTypeQuerye8ab03e5};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class People2PersonsApi extends InfobipSDK
{
    public static function delete(
        ?IdentifierSenderTypeQuerye8ab03e5 $query = null,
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
            responses: [200 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function get(
        ?GetASinglePersonOrAListOfPeopleQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetASinglePersonOrAListOfPeopleResponse200|GetASinglePersonOrAListOfPeopleResponse2002 {
        $connector = self::connection($connector);
        /** @var GetASinglePersonOrAListOfPeopleResponse200|GetASinglePersonOrAListOfPeopleResponse2002 $result */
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
            responses: [200 => ['application/json' => GetASinglePersonOrAListOfPeopleResponse200::class, 'application/xml' => GetASinglePersonOrAListOfPeopleResponse2002::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        PartialPersonUpdateBody|null $body = null,
        ?IdentifierSenderTypeQuerye8ab03e5 $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PartialPersonUpdateResponse200|PartialPersonUpdateResponse2002 {
        $connector = self::connection($connector);
        /** @var PartialPersonUpdateResponse200|PartialPersonUpdateResponse2002 $result */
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
            responses: [200 => ['application/json' => PartialPersonUpdateResponse200::class, 'application/xml' => PartialPersonUpdateResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateANewPersonBody|null $body = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CreateANewPersonResponse200|CreateANewPersonResponse2002 {
        $connector = self::connection($connector);
        /** @var CreateANewPersonResponse200|CreateANewPersonResponse2002 $result */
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
            responses: [200 => ['application/json' => CreateANewPersonResponse200::class, 'application/xml' => CreateANewPersonResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        UpdateAPersonBody|null $body = null,
        ?IdentifierSenderTypeQuerye8ab03e5 $query = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): UpdateAPersonResponse200|UpdateAPersonResponse2002 {
        $connector = self::connection($connector);
        /** @var UpdateAPersonResponse200|UpdateAPersonResponse2002 $result */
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
            responses: [200 => ['application/json' => UpdateAPersonResponse200::class, 'application/xml' => UpdateAPersonResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
