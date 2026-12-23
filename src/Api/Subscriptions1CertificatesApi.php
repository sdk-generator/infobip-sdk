<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, CertificateDetailsPage, CertificateDetailsResponse, CertificateStatusResponse,
    CertificateUploadRequest, IdOnlyCertificateResponse
};
use \InfobipSDK\Headers\UploadCertificateResponse201Headers;
use \InfobipSDK\Path\CertificateIdPath;
use \InfobipSDK\Query\DirectionPageSearchSizeSortByQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Subscriptions1CertificatesApi extends InfobipSDK
{
    public static function get(
        ?DirectionPageSearchSizeSortByQuery $query = null,
        ?Connector $connector = null,
    ): CertificateDetailsPage {
        /** @var CertificateDetailsPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/1/certificates',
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
            responses: [200 => CertificateDetailsPage::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see UploadCertificateResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        CertificateUploadRequest $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CertificateStatusResponse {
        /** @var CertificateStatusResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/subscriptions/1/certificates',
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
            responses: [201 => CertificateStatusResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCertificateId(
        CertificateIdPath $path,
        ?Connector $connector = null,
    ): IdOnlyCertificateResponse {
        /** @var IdOnlyCertificateResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/subscriptions/1/certificates/{certificateId}',
            path: $path,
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
            responses: [200 => IdOnlyCertificateResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCertificateId(
        CertificateIdPath $path,
        ?Connector $connector = null,
    ): CertificateDetailsResponse {
        /** @var CertificateDetailsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/1/certificates/{certificateId}',
            path: $path,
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
            responses: [200 => CertificateDetailsResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
