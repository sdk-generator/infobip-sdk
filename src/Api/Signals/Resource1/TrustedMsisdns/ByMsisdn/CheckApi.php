<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Signals\Resource1\TrustedMsisdns\ByMsisdn;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ErrorResponse, TrustedMsisdnCheckResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CheckApi extends InfobipSDK
{
    public static function getByMsisdn(
        string $msisdn,
        ?Connector $connector = null,
    ): TrustedMsisdnCheckResponse {
        /** @var TrustedMsisdnCheckResponse $result */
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
            responses: [200 => TrustedMsisdnCheckResponse::class, 400 => ErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
