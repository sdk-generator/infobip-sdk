<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Cb1ef9a380a46bb9d49281818dd22b206a7f89260670bd103daadd3abc4386a3QuerySmsResponse,
    N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException
};
use \InfobipSDK\Query\SendSmsMessageOverQueryParametersQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms1TextQueryApi extends InfobipSDK
{
    public static function get(
        SendSmsMessageOverQueryParametersQuery $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Cb1ef9a380a46bb9d49281818dd22b206a7f89260670bd103daadd3abc4386a3QuerySmsResponse {
        $connector = self::connection($connector);
        /** @var Cb1ef9a380a46bb9d49281818dd22b206a7f89260670bd103daadd3abc4386a3QuerySmsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/1/text/query',
            query: $query,
            auth: [],
            responses: [200 => ['application/json' => Cb1ef9a380a46bb9d49281818dd22b206a7f89260670bd103daadd3abc4386a3QuerySmsResponse::class, 'application/xml' => Cb1ef9a380a46bb9d49281818dd22b206a7f89260670bd103daadd3abc4386a3QuerySmsResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
