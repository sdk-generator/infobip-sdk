<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7ErrorResponse,
    N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7TrustedMsisdnCheckResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Signals1TrustedMsisdnsCheckApi extends InfobipSDK
{
    public static function getByMsisdn(
        string $msisdn,
        ?Connector $connector = null,
    ): N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7TrustedMsisdnCheckResponse {
        /** @var N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7TrustedMsisdnCheckResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/signals/1/trusted-msisdns/{msisdn}/check',
            path: new UriParams(['msisdn' => $msisdn]),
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
            responses: [200 => N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7TrustedMsisdnCheckResponse::class, 400 => N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7ErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
