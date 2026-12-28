<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource2\Companies;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\People\ApiException as PeopleApiException;
use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\{Delete, Patch, Post};
use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Delete\{Response200, Response207};
use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Patch\{
    Response200 as PatchResponse200, Response207 as PatchResponse207
};
use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Post\{
    Response200 as PostResponse200, Response207 as PostResponse207
};
use \InfobipSDK\Enums\People\Resource2\Companies\Batch\Delete\ContentType;
use \InfobipSDK\Enums\People\Resource2\Companies\Batch\Post\ContentType as PostContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class BatchApi extends InfobipSDK
{
    public static function delete(
        Delete|null $body = null,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200|Response207 {
        $connector = self::connection($connector);
        /** @var Response200|Response207 $result */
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
            responses: [200 => ['application/json' => Response200::class, 'application/xml' => Response200::class], 207 => ['application/json' => Response207::class, 'application/xml' => Response207::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        Patch|null $body = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PatchResponse200|PatchResponse207 {
        $connector = self::connection($connector);
        /** @var PatchResponse200|PatchResponse207 $result */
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
            responses: [200 => ['application/json' => PatchResponse200::class, 'application/xml' => PatchResponse200::class], 207 => ['application/json' => PatchResponse207::class, 'application/xml' => PatchResponse207::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?PostContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PostResponse200|PostResponse207 {
        $connector = self::connection($connector);
        /** @var PostResponse200|PostResponse207 $result */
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
            responses: [200 => ['application/json' => PostResponse200::class, 'application/xml' => PostResponse200::class], 207 => ['application/json' => PostResponse207::class, 'application/xml' => PostResponse207::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => PeopleApiException::class, 'application/xml' => PeopleApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
