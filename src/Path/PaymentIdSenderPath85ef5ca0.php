<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Request\UriParams;

final class PaymentIdSenderPath85ef5ca0 extends UriParams
{
    #[Required, Pattern('^[A-Za-z0-9\\-_.]{1,35}$'), Length(min: 1)]
    public string $paymentId;

    #[Required, Length(min: 1)]
    public string $sender;
}
