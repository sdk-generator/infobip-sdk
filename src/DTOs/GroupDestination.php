<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GroupDestinationGroup;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class GroupDestination extends DTO
{
    #[Required, Items(min: 1, max: 200)]
    public GroupDestinationGroup $group;
}
