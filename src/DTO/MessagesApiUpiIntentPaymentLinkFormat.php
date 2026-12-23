<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class MessagesApiUpiIntentPaymentLinkFormat extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'LINK';

    public string $paymentLink;
}
