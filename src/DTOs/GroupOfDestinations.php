<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GroupOfDestinationsGroup;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class GroupOfDestinations extends DTO
{
    #[Required, Items(min: 1, max: 200)]
    public GroupOfDestinationsGroup $group;
}
