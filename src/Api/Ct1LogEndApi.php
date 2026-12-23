<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    Afc47ed3ecce0d042db7648b2699b209de7fd712b3df90ffbf75e4058f683890ApiException, ApiException, LogEndTagResponse200,
    LogEndTagResponse2002
};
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
            responses: [200 => ['application/json' => LogEndTagResponse200::class, 'application/xml' => LogEndTagResponse2002::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => Afc47ed3ecce0d042db7648b2699b209de7fd712b3df90ffbf75e4058f683890ApiException::class, 'application/xml' => Afc47ed3ecce0d042db7648b2699b209de7fd712b3df90ffbf75e4058f683890ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => Afc47ed3ecce0d042db7648b2699b209de7fd712b3df90ffbf75e4058f683890ApiException::class, 'application/xml' => Afc47ed3ecce0d042db7648b2699b209de7fd712b3df90ffbf75e4058f683890ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
