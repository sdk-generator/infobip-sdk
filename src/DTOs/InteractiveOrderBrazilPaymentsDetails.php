<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveOrderBrazilPaymentsDetailsPayments;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderBrazilPaymentsDetails extends DTO
{
    #[Required]
    public string $type;

    #[Items(min: 1, max: 2)]
    public InteractiveOrderBrazilPaymentsDetailsPayments $payments;
}
