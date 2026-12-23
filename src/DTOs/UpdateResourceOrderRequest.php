<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdateResourceOrderRequestRequirements;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateResourceOrderRequest extends DTO
{
    #[Required]
    public UpdateResourceOrderRequestRequirements $requirements;
}
