<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class PaymentIdSenderPath36f4e072 extends UriParams
{
    #[Required, Length(min: 1, max: 25)]
    public string $paymentId;

    #[Required, Length(min: 1)]
    public string $sender;
}
