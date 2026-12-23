<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CompactButtonsItems;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class CompactButtons extends DTO
{
    #[Required, Items(min: 1, max: 2)]
    public CompactButtonsItems $items;
}
