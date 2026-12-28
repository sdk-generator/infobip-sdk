<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Payments\Upi\Payu;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByPaymentId extends UriParams
{
    #[Length(min: 1, max: 25)]
    public string $paymentId;

    #[Length(min: 1)]
    public string $sender;
}
