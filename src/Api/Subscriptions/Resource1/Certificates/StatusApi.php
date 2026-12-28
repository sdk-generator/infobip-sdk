<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Subscriptions\Resource1\Certificates;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, CertificateStatusPage, CertificateStatusResponse, WhatsappApiException};
use \InfobipSDK\Path\Subscriptions\Resource1\Certificates\Status\ByCertificateId;
use \InfobipSDK\Query\Subscriptions\Resource1\Certificates\Status\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StatusApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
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
            responses: [200 => CertificateStatusPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCertificateId(
        ByCertificateId $path,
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
            responses: [200 => CertificateStatusResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
