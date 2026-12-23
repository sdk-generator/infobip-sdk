<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveOrderUPIPGRazorpayPaymentStatus extends DTO
{
    #[Required]
    public string $type;

    #[Pattern('[A-Za-z0-9\\-_.]{1,35}')]
    public string $id;
}
