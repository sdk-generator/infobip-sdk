<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    AddPersonContactInformationBody, AddPersonContactInformationResponse200, AddPersonContactInformationResponse2002,
    ApiException, DeletePersonContactInformationBody, DeletePersonContactInformationResponse200,
    DeletePersonContactInformationResponse2002,
    N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException, SetPersonContactInformationBody,
    SetPersonContactInformationResponse200, SetPersonContactInformationResponse2002
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \InfobipSDK\Query\IdentifierSenderTypeQuerye8ab03e5;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class People2PersonsContactInformationApi extends InfobipSDK
{
    public static function delete(
        DeletePersonContactInformationBody|null $body = null,
        ?IdentifierSenderTypeQuerye8ab03e5 $query = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): DeletePersonContactInformationResponse200|DeletePersonContactInformationResponse2002 {
        $connector = self::connection($connector);
        /** @var DeletePersonContactInformationResponse200|DeletePersonContactInformationResponse2002 $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/people/2/persons/contactInformation',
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
            responses: [200 => ['application/json' => DeletePersonContactInformationResponse200::class, 'application/xml' => DeletePersonContactInformationResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        AddPersonContactInformationBody|null $body = null,
        ?IdentifierSenderTypeQuerye8ab03e5 $query = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): AddPersonContactInformationResponse200|AddPersonContactInformationResponse2002 {
        $connector = self::connection($connector);
        /** @var AddPersonContactInformationResponse200|AddPersonContactInformationResponse2002 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/people/2/persons/contactInformation',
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
            responses: [200 => ['application/json' => AddPersonContactInformationResponse200::class, 'application/xml' => AddPersonContactInformationResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        SetPersonContactInformationBody|null $body = null,
        ?IdentifierSenderTypeQuerye8ab03e5 $query = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): SetPersonContactInformationResponse200|SetPersonContactInformationResponse2002 {
        $connector = self::connection($connector);
        /** @var SetPersonContactInformationResponse200|SetPersonContactInformationResponse2002 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/people/2/persons/contactInformation',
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
            responses: [200 => ['application/json' => SetPersonContactInformationResponse200::class, 'application/xml' => SetPersonContactInformationResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
