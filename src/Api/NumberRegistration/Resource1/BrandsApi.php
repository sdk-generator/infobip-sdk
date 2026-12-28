<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, GovernmentBrand, NonProfitBrand, PageResponseBrand, PrivateCompanyBrand, PublicCompanyBrand,
    TollFreeBrand, WhatsappApiException
};
use \InfobipSDK\Headers\NumberRegistration\Resource1\Brands\Post;
use \InfobipSDK\Headers\NumberRegistration\Resource1\Brands\ByBrandId\Put;
use \InfobipSDK\Headers\NumberRegistration\Resource1\Brands\Post\Response201;
use \InfobipSDK\Query\NumberRegistration\Resource1\Brands\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class BrandsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): PageResponseBrand {
        /** @var PageResponseBrand $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/brands',
            query: $query,
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => PageResponseBrand::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function post(
        GovernmentBrand|NonProfitBrand|PrivateCompanyBrand|PublicCompanyBrand|TollFreeBrand $body,
        Post $headers = new Post(),
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): GovernmentBrand|NonProfitBrand|PrivateCompanyBrand|PublicCompanyBrand|TollFreeBrand {
        /** @var GovernmentBrand|NonProfitBrand|PrivateCompanyBrand|PublicCompanyBrand|TollFreeBrand $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number-registration/1/brands',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [201 => new Discriminator('type', ['TENDLC_GOVERNMENT' => GovernmentBrand::class, 'TENDLC_NON_PROFIT' => NonProfitBrand::class, 'TENDLC_PRIVATE_COMPANY' => PrivateCompanyBrand::class, 'TENDLC_PUBLIC_COMPANY' => PublicCompanyBrand::class, 'TOLL_FREE_NUMBER' => TollFreeBrand::class]), 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByBrandId(
        string $brandId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/number-registration/1/brands/{brandId}',
            path: new UriParams(['brandId' => $brandId]),
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [204 => null, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByBrandId(
        string $brandId,
        ?Connector $connector = null,
    ): GovernmentBrand|NonProfitBrand|PrivateCompanyBrand|PublicCompanyBrand|TollFreeBrand {
        /** @var GovernmentBrand|NonProfitBrand|PrivateCompanyBrand|PublicCompanyBrand|TollFreeBrand $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/brands/{brandId}',
            path: new UriParams(['brandId' => $brandId]),
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => new Discriminator('type', ['TENDLC_GOVERNMENT' => GovernmentBrand::class, 'TENDLC_NON_PROFIT' => NonProfitBrand::class, 'TENDLC_PRIVATE_COMPANY' => PrivateCompanyBrand::class, 'TENDLC_PUBLIC_COMPANY' => PublicCompanyBrand::class, 'TOLL_FREE_NUMBER' => TollFreeBrand::class]), 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByBrandId(
        string $brandId,
        GovernmentBrand|NonProfitBrand|PrivateCompanyBrand|PublicCompanyBrand|TollFreeBrand $body,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): GovernmentBrand|NonProfitBrand|PrivateCompanyBrand|PublicCompanyBrand|TollFreeBrand {
        /** @var GovernmentBrand|NonProfitBrand|PrivateCompanyBrand|PublicCompanyBrand|TollFreeBrand $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/number-registration/1/brands/{brandId}',
            path: new UriParams(['brandId' => $brandId]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => new Discriminator('type', ['TENDLC_GOVERNMENT' => GovernmentBrand::class, 'TENDLC_NON_PROFIT' => NonProfitBrand::class, 'TENDLC_PRIVATE_COMPANY' => PrivateCompanyBrand::class, 'TENDLC_PUBLIC_COMPANY' => PublicCompanyBrand::class, 'TOLL_FREE_NUMBER' => TollFreeBrand::class]), 202 => new Discriminator('type', ['TENDLC_GOVERNMENT' => GovernmentBrand::class, 'TENDLC_NON_PROFIT' => NonProfitBrand::class, 'TENDLC_PRIVATE_COMPANY' => PrivateCompanyBrand::class, 'TENDLC_PUBLIC_COMPANY' => PublicCompanyBrand::class, 'TOLL_FREE_NUMBER' => TollFreeBrand::class]), 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
