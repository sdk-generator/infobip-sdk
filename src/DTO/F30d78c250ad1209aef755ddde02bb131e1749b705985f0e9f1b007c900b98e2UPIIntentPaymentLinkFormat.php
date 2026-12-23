<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiUpiIntentPaymentFormatType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2UPIIntentPaymentLinkFormat extends DTO
{
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiUpiIntentPaymentFormatType $type;

    #[Length(min: 1)]
    public string $paymentLink;
}
