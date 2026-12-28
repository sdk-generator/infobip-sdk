<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\Senders\BySender\Payments\Upi;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, WhatsappApiException};
use \InfobipSDK\DTOs\Whatsapp\Resource1\Senders\BySender\Payments\Br\ByPaymentId\Get\Payment;
use \InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Payments\Upi\Payu\ByPaymentId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PayuApi extends InfobipSDK
{
    public static function getBySenderAndPaymentId(
        ByPaymentId $path,
        ?Connector $connector = null,
    ): Payment {
        /** @var Payment $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/senders/{sender}/payments/upi/payu/{paymentId}',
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
            responses: [200 => Payment::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
