<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallingPermissionActionLimitArray;
use \InfobipSDK\Enums\CallingPermissionActionName;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallingPermissionAction extends DTO
{
    #[Required]
    public bool $canPerformAction;

    #[Required]
    public CallingPermissionActionLimitArray $limits;

    #[Required]
    public CallingPermissionActionName $name;
}
