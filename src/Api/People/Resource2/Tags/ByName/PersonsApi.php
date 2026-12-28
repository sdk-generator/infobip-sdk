<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource2\Tags\ByName;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\People\ApiException as PeopleApiException;
use \InfobipSDK\DTOs\People\Resource2\Tags\ByName\Persons\{Delete, Patch};
use \InfobipSDK\Enums\People\Resource2\Tags\ByName\Persons\Delete\ContentType;
use \InfobipSDK\Enums\People\Resource2\Tags\ByName\Persons\Patch\ContentType as PatchContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class PersonsApi extends InfobipSDK
{
    public static function deleteByName(
        string $name,
        Delete|null $body = null,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): string {
        $connector = self::connection($connector);
        /** @var string $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/people/2/tags/{name}/persons',
            path: new UriParams(['name' => $name]),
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
            responses: [200 => ['application/json' => 'string', 'application/xml' => 'string'], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByName(
        string $name,
        Patch|null $body = null,
        ?PatchContentType $contentType = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PATCH,
            uri: '/people/2/tags/{name}/persons',
            path: new UriParams(['name' => $name]),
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
            responses: [200 => null, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            connector: self::connection($connector),
        );
    }
}
