<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallingPermissionActionLimits;
use \InfobipSDK\Enums\CallingPermissionActionName;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallingPermissionAction extends DTO
{
    #[Required]
    public bool $canPerformAction;

    #[Required]
    public CallingPermissionActionLimits $limits;

    #[Required]
    public CallingPermissionActionName $name;
}
