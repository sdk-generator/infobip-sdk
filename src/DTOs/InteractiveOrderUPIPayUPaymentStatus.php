<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderUPIPayUPaymentStatus extends DTO
{
    #[Required]
    public string $type;

    #[Required, Length(min: 1, max: 25)]
    public string $id;
}
