<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, CreateCompaniesBody, CreateCompaniesResponse200, CreateCompaniesResponse2002,
    CreateCompaniesResponse207, CreateCompaniesResponse2072, DeleteCompaniesBody, DeleteCompaniesResponse200,
    DeleteCompaniesResponse2002, DeleteCompaniesResponse207, DeleteCompaniesResponse2072,
    N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException, UpdateCompaniesBody,
    UpdateCompaniesResponse200, UpdateCompaniesResponse2002, UpdateCompaniesResponse207, UpdateCompaniesResponse2072
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class People2CompaniesBatchApi extends InfobipSDK
{
    public static function delete(
        DeleteCompaniesBody|null $body = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): DeleteCompaniesResponse200|DeleteCompaniesResponse2002|DeleteCompaniesResponse207|DeleteCompaniesResponse2072 {
        $connector = self::connection($connector);
        /** @var DeleteCompaniesResponse200|DeleteCompaniesResponse2002|DeleteCompaniesResponse207|DeleteCompaniesResponse2072 $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/people/2/companies/batch',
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
            responses: [200 => ['application/json' => DeleteCompaniesResponse200::class, 'application/xml' => DeleteCompaniesResponse2002::class], 207 => ['application/json' => DeleteCompaniesResponse207::class, 'application/xml' => DeleteCompaniesResponse2072::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        UpdateCompaniesBody|null $body = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): UpdateCompaniesResponse200|UpdateCompaniesResponse2002|UpdateCompaniesResponse207|UpdateCompaniesResponse2072 {
        $connector = self::connection($connector);
        /** @var UpdateCompaniesResponse200|UpdateCompaniesResponse2002|UpdateCompaniesResponse207|UpdateCompaniesResponse2072 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/people/2/companies/batch',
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
            responses: [200 => ['application/json' => UpdateCompaniesResponse200::class, 'application/xml' => UpdateCompaniesResponse2002::class], 207 => ['application/json' => UpdateCompaniesResponse207::class, 'application/xml' => UpdateCompaniesResponse2072::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateCompaniesBody|null $body = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): CreateCompaniesResponse200|CreateCompaniesResponse2002|CreateCompaniesResponse207|CreateCompaniesResponse2072 {
        $connector = self::connection($connector);
        /** @var CreateCompaniesResponse200|CreateCompaniesResponse2002|CreateCompaniesResponse207|CreateCompaniesResponse2072 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/people/2/companies/batch',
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
            responses: [200 => ['application/json' => CreateCompaniesResponse200::class, 'application/xml' => CreateCompaniesResponse2002::class], 207 => ['application/json' => CreateCompaniesResponse207::class, 'application/xml' => CreateCompaniesResponse2072::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class, 'application/xml' => N85ef14f921059c8d596d8b833b8a149dc14381e2ba3cfb5faaea9e6ec02a0f36ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
