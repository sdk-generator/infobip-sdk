<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiUpiIntentPaymentFormatType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UPIIntentPaymentLinkFormat extends DTO
{
    public MessagesApiUpiIntentPaymentFormatType $type;

    #[Length(min: 1)]
    public string $paymentLink;
}
