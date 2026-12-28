<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderDetailsDiscount extends DTO
{
    #[Required]
    public InteractiveOrderDetailsDescriptiveAmount $amount;

    #[Length(min: 0, max: 60)]
    public string $programName;
}
