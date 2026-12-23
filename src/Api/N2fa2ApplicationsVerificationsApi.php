<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, ApiException4, Get2faVerificationStatusResponse200, Get2faVerificationStatusResponse2002
};
use \InfobipSDK\Query\Get2faVerificationStatusQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class N2fa2ApplicationsVerificationsApi extends InfobipSDK
{
    public static function getByAppId(
        string $appId,
        Get2faVerificationStatusQuery $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Get2faVerificationStatusResponse200|Get2faVerificationStatusResponse2002 {
        $connector = self::connection($connector);
        /** @var Get2faVerificationStatusResponse200|Get2faVerificationStatusResponse2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/2fa/2/applications/{appId}/verifications',
            path: new UriParams(['appId' => $appId]),
            query: $query,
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
            responses: [200 => ['application/json' => Get2faVerificationStatusResponse200::class, 'application/xml' => Get2faVerificationStatusResponse2002::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
