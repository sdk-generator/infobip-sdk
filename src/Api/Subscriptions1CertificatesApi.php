<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateDetailsPage,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateDetailsResponse,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateStatusResponse,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateUploadRequest,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyCertificateResponse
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
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateDetailsPage {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateDetailsPage $result */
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateDetailsPage::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see UploadCertificateResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateUploadRequest $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateStatusResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateStatusResponse $result */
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
            responses: [201 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateStatusResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCertificateId(
        CertificateIdPath $path,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyCertificateResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyCertificateResponse $result */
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyCertificateResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCertificateId(
        CertificateIdPath $path,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateDetailsResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateDetailsResponse $result */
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateDetailsResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
