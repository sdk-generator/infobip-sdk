<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPageResponseBrand,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand,
    N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException
};
use \InfobipSDK\Headers\{CreateBrandResponse201Headers, XResourceRequestIdHeaders};
use \InfobipSDK\Query\GetBrandsQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class NumberRegistration1BrandsApi extends InfobipSDK
{
    public static function get(
        ?GetBrandsQuery $query = null,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPageResponseBrand {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPageResponseBrand $result */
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
            responses: [200 => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPageResponseBrand::class, 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CreateBrandResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand $body,
        XResourceRequestIdHeaders $headers = new XResourceRequestIdHeaders(),
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand $result */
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
            responses: [201 => new Discriminator('type', ['TENDLC_GOVERNMENT' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand::class, 'TENDLC_NON_PROFIT' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand::class, 'TENDLC_PRIVATE_COMPANY' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand::class, 'TENDLC_PUBLIC_COMPANY' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand::class, 'TOLL_FREE_NUMBER' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand::class]), 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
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
            responses: [204 => null, 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByBrandId(
        string $brandId,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand $result */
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
            responses: [200 => new Discriminator('type', ['TENDLC_GOVERNMENT' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand::class, 'TENDLC_NON_PROFIT' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand::class, 'TENDLC_PRIVATE_COMPANY' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand::class, 'TENDLC_PUBLIC_COMPANY' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand::class, 'TOLL_FREE_NUMBER' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand::class]), 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByBrandId(
        string $brandId,
        N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand $body,
        XResourceRequestIdHeaders $headers = new XResourceRequestIdHeaders(),
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand $result */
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
            responses: [200 => new Discriminator('type', ['TENDLC_GOVERNMENT' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand::class, 'TENDLC_NON_PROFIT' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand::class, 'TENDLC_PRIVATE_COMPANY' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand::class, 'TENDLC_PUBLIC_COMPANY' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand::class, 'TOLL_FREE_NUMBER' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand::class]), 202 => new Discriminator('type', ['TENDLC_GOVERNMENT' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGovernmentBrand::class, 'TENDLC_NON_PROFIT' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNonProfitBrand::class, 'TENDLC_PRIVATE_COMPANY' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPrivateCompanyBrand::class, 'TENDLC_PUBLIC_COMPANY' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand::class, 'TOLL_FREE_NUMBER' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand::class]), 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
