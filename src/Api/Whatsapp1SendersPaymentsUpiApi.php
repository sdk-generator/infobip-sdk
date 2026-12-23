<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N3c57fc8acf96933d1896c672a41450fccb946974464fd5e3ce94ed2b207c06afPayment,
    N790123005ad6e23bd7e4622ede8f0ed5301700e1d8b1837e5f4cdfdda800eaa2ApiException
};
use \InfobipSDK\Path\PaymentIdSenderPath85ef5ca0;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1SendersPaymentsUpiApi extends InfobipSDK
{
    public static function getBySenderAndPaymentId(
        PaymentIdSenderPath85ef5ca0 $path,
        ?Connector $connector = null,
    ): N3c57fc8acf96933d1896c672a41450fccb946974464fd5e3ce94ed2b207c06afPayment {
        /** @var N3c57fc8acf96933d1896c672a41450fccb946974464fd5e3ce94ed2b207c06afPayment $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/senders/{sender}/payments/upi/{paymentId}',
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
            responses: [200 => N3c57fc8acf96933d1896c672a41450fccb946974464fd5e3ce94ed2b207c06afPayment::class, 400 => N790123005ad6e23bd7e4622ede8f0ed5301700e1d8b1837e5f4cdfdda800eaa2ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
