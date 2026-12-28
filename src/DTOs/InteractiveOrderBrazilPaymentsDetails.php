<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveAllowedOrderBrazilPaymentsDetailsArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderBrazilPaymentsDetails extends DTO
{
    #[Required]
    public string $type;

    #[Required, Length(min: 1, max: 2)]
    public InteractiveAllowedOrderBrazilPaymentsDetailsArray $payments;
}
