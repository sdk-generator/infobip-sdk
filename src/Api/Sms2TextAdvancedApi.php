<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N1612e6f124bb6c5b1f4f7b12ca64104d59fdfdf779c97454e478b219583b9d48SMSAdvancedTextualRequest,
    N33e5f9b198702dad16ca1f81c1bb567a11b08d145013a25f78031b56a52d656bSMSResponse,
    N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms2TextAdvancedApi extends InfobipSDK
{
    public static function post(
        N1612e6f124bb6c5b1f4f7b12ca64104d59fdfdf779c97454e478b219583b9d48SMSAdvancedTextualRequest $body,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N33e5f9b198702dad16ca1f81c1bb567a11b08d145013a25f78031b56a52d656bSMSResponse {
        $connector = self::connection($connector);
        /** @var N33e5f9b198702dad16ca1f81c1bb567a11b08d145013a25f78031b56a52d656bSMSResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/sms/2/text/advanced',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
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
            responses: [200 => ['application/json' => N33e5f9b198702dad16ca1f81c1bb567a11b08d145013a25f78031b56a52d656bSMSResponse::class, 'application/xml' => N33e5f9b198702dad16ca1f81c1bb567a11b08d145013a25f78031b56a52d656bSMSResponse::class], 400 => ['application/json' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class, 'application/xml' => N578c889dd8f68587bd351066c5c6572a98ea0c15c65b5cacb8779be90fbfbb70ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
