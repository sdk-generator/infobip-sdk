<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ActionsResponseActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ActionsResponse extends DTO
{
    #[Required]
    public ActionsResponseActions $actions;
}
