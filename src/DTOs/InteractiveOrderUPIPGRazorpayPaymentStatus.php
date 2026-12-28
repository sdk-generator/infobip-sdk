<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderUPIPGRazorpayPaymentStatus extends DTO
{
    #[Required]
    public string $type;

    #[Required, Pattern('[A-Za-z0-9\\-_.]{1,35}')]
    public string $id;
}
