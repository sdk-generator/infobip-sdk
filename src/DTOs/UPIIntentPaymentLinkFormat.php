<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\UPIIntentPaymentFormatType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UPIIntentPaymentLinkFormat extends DTO
{
    public UPIIntentPaymentFormatType $type;

    #[Length(min: 1)]
    public string $paymentLink;
}
