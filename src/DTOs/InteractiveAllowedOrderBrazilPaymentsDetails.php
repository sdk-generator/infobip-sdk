<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InteractiveAllowedOrderBrazilPaymentsDetails extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $type;
}
