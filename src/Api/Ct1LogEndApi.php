<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiException, ApiException5, LogEndTagResponse200, LogEndTagResponse2002};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class Ct1LogEndApi extends InfobipSDK
{
    public static function postByMessageId(
        string $messageId,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): LogEndTagResponse200|LogEndTagResponse2002 {
        $connector = self::connection($connector);
        /** @var LogEndTagResponse200|LogEndTagResponse2002 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ct/1/log/end/{messageId}',
            path: new UriParams(['messageId' => $messageId]),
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
            responses: [200 => ['application/json' => LogEndTagResponse200::class, 'application/xml' => LogEndTagResponse2002::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException5::class, 'application/xml' => ApiException5::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException5::class, 'application/xml' => ApiException5::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
