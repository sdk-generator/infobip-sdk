<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiException, ApiException3, BatchAddPersonsToCompanyBody, BatchRemovePersonsFromCompanyBody};
use \InfobipSDK\Enums\{BatchAddPersonsToCompanyContentType, BatchRemovePersonsFromCompanyContentType};
use \InfobipSDK\Query\{BatchAddPersonsToCompanyQuery, BatchRemovePersonsFromCompanyQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class People2CompaniesPersonsApi extends InfobipSDK
{
    public static function delete(
        BatchRemovePersonsFromCompanyBody|null $body = null,
        ?BatchRemovePersonsFromCompanyQuery $query = null,
        ?BatchRemovePersonsFromCompanyContentType $contentType = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/people/2/companies/persons',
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
            responses: [200 => null, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class]],
            connector: self::connection($connector),
        );
    }

    public static function patch(
        BatchAddPersonsToCompanyBody|null $body = null,
        ?BatchAddPersonsToCompanyQuery $query = null,
        ?BatchAddPersonsToCompanyContentType $contentType = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PATCH,
            uri: '/people/2/companies/persons',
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
            responses: [200 => null, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class]],
            connector: self::connection($connector),
        );
    }
}
