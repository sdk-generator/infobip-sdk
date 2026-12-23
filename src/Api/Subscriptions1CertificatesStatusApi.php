<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, CertificateStatusPage, CertificateStatusResponse};
use \InfobipSDK\Path\CertificateIdPath;
use \InfobipSDK\Query\DirectionPageSearchSizeSortByQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Subscriptions1CertificatesStatusApi extends InfobipSDK
{
    public static function get(
        ?DirectionPageSearchSizeSortByQuery $query = null,
        ?Connector $connector = null,
    ): CertificateStatusPage {
        /** @var CertificateStatusPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/1/certificates/status',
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
            responses: [200 => CertificateStatusPage::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCertificateId(
        CertificateIdPath $path,
        ?Connector $connector = null,
    ): CertificateStatusResponse {
        /** @var CertificateStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/1/certificates/status/{certificateId}',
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
            responses: [200 => CertificateStatusResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
