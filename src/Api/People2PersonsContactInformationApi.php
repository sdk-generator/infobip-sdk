<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ApiException3};
use \InfobipSDK\DTOs\People\Resource2\Persons\ContactInformation\{Delete, Patch, Put};
use \InfobipSDK\DTOs\People\Resource2\Persons\ContactInformation\Delete\{Response200, Response2002};
use \InfobipSDK\DTOs\People\Resource2\Persons\ContactInformation\Patch\{
    Response200 as Response2003, Response2002 as Response20022
};
use \InfobipSDK\DTOs\People\Resource2\Persons\ContactInformation\Put\{
    Response200 as Response2004, Response2002 as Response20023
};
use \InfobipSDK\Enums\{
    AddPersonContactInformationContentType, DeletePersonContactInformationContentType,
    SetPersonContactInformationContentType
};
use \InfobipSDK\Query\IdentifierSenderTypeQuerye8ab03e5;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class People2PersonsContactInformationApi extends InfobipSDK
{
    public static function delete(
        Delete|null $body = null,
        ?IdentifierSenderTypeQuerye8ab03e5 $query = null,
        ?DeletePersonContactInformationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200|Response2002 {
        $connector = self::connection($connector);
        /** @var Response200|Response2002 $result */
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
            responses: [200 => ['application/json' => Response200::class, 'application/xml' => Response2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        Patch|null $body = null,
        ?IdentifierSenderTypeQuerye8ab03e5 $query = null,
        ?AddPersonContactInformationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response2003|Response20022 {
        $connector = self::connection($connector);
        /** @var Response2003|Response20022 $result */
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
            responses: [200 => ['application/json' => Response2003::class, 'application/xml' => Response20022::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        Put|null $body = null,
        ?IdentifierSenderTypeQuerye8ab03e5 $query = null,
        ?SetPersonContactInformationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response2004|Response20023 {
        $connector = self::connection($connector);
        /** @var Response2004|Response20023 $result */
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
            responses: [200 => ['application/json' => Response2004::class, 'application/xml' => Response20023::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
