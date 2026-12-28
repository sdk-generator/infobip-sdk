<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Payments\Upi;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Request\UriParams;

final class ByPaymentId extends UriParams
{
    #[Pattern('^[A-Za-z0-9\\-_.]{1,35}$'), Length(min: 1)]
    public string $paymentId;

    #[Length(min: 1)]
    public string $sender;
}
