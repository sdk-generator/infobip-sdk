<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, BatchPeopleCreateBody, BatchPeopleCreateResponse200, BatchPeopleCreateResponse2002,
    BatchPeopleCreateResponse207, BatchPeopleCreateResponse2072, BatchPeopleDeleteBody, BatchPeopleDeleteResponse200,
    BatchPeopleDeleteResponse2002, BatchPeopleDeleteResponse207, BatchPeopleDeleteResponse2072, BatchPeopleUpdateBody,
    BatchPeopleUpdateResponse200, BatchPeopleUpdateResponse2002, BatchPeopleUpdateResponse207,
    BatchPeopleUpdateResponse2072, N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class People2PersonsBatchApi extends InfobipSDK
{
    public static function delete(
        BatchPeopleDeleteBody|null $body = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BatchPeopleDeleteResponse200|BatchPeopleDeleteResponse2002|BatchPeopleDeleteResponse207|BatchPeopleDeleteResponse2072 {
        $connector = self::connection($connector);
        /** @var BatchPeopleDeleteResponse200|BatchPeopleDeleteResponse2002|BatchPeopleDeleteResponse207|BatchPeopleDeleteResponse2072 $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/people/2/persons/batch',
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
            responses: [200 => ['application/json' => BatchPeopleDeleteResponse200::class, 'application/xml' => BatchPeopleDeleteResponse2002::class], 207 => ['application/json' => BatchPeopleDeleteResponse207::class, 'application/xml' => BatchPeopleDeleteResponse2072::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        BatchPeopleUpdateBody|null $body = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BatchPeopleUpdateResponse200|BatchPeopleUpdateResponse2002|BatchPeopleUpdateResponse207|BatchPeopleUpdateResponse2072 {
        $connector = self::connection($connector);
        /** @var BatchPeopleUpdateResponse200|BatchPeopleUpdateResponse2002|BatchPeopleUpdateResponse207|BatchPeopleUpdateResponse2072 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/people/2/persons/batch',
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
            responses: [200 => ['application/json' => BatchPeopleUpdateResponse200::class, 'application/xml' => BatchPeopleUpdateResponse2002::class], 207 => ['application/json' => BatchPeopleUpdateResponse207::class, 'application/xml' => BatchPeopleUpdateResponse2072::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        BatchPeopleCreateBody|null $body = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): BatchPeopleCreateResponse200|BatchPeopleCreateResponse2002|BatchPeopleCreateResponse207|BatchPeopleCreateResponse2072 {
        $connector = self::connection($connector);
        /** @var BatchPeopleCreateResponse200|BatchPeopleCreateResponse2002|BatchPeopleCreateResponse207|BatchPeopleCreateResponse2072 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/people/2/persons/batch',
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
            responses: [200 => ['application/json' => BatchPeopleCreateResponse200::class, 'application/xml' => BatchPeopleCreateResponse2002::class], 207 => ['application/json' => BatchPeopleCreateResponse207::class, 'application/xml' => BatchPeopleCreateResponse2072::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
