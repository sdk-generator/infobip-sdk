<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ApiException3};
use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\{Delete, Patch, Post};
use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Delete\{Response200, Response2002, Response207, Response2072};
use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Patch\{
    Response200 as Response2003, Response2002 as Response20022, Response207 as Response2073, Response2072 as
    Response20722
};
use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Post\{
    Response200 as Response2004, Response2002 as Response20023, Response207 as Response2074, Response2072 as
    Response20723
};
use \InfobipSDK\Enums\{CreateCompaniesContentType, DeleteCompaniesContentType};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class People2CompaniesBatchApi extends InfobipSDK
{
    public static function delete(
        Delete|null $body = null,
        ?DeleteCompaniesContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200|Response2002|Response207|Response2072 {
        $connector = self::connection($connector);
        /** @var Response200|Response2002|Response207|Response2072 $result */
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
            responses: [200 => ['application/json' => Response200::class, 'application/xml' => Response2002::class], 207 => ['application/json' => Response207::class, 'application/xml' => Response2072::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patch(
        Patch|null $body = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response2003|Response20022|Response2073|Response20722 {
        $connector = self::connection($connector);
        /** @var Response2003|Response20022|Response2073|Response20722 $result */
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
            responses: [200 => ['application/json' => Response2003::class, 'application/xml' => Response20022::class], 207 => ['application/json' => Response2073::class, 'application/xml' => Response20722::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?CreateCompaniesContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response2004|Response20023|Response2074|Response20723 {
        $connector = self::connection($connector);
        /** @var Response2004|Response20023|Response2074|Response20723 $result */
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
            responses: [200 => ['application/json' => Response2004::class, 'application/xml' => Response20023::class], 207 => ['application/json' => Response2074::class, 'application/xml' => Response20723::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException3::class, 'application/xml' => ApiException3::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
