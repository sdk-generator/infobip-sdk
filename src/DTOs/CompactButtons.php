<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ButtonItemArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CompactButtons extends DTO
{
    #[Required, Length(min: 1, max: 2)]
    public ButtonItemArray $items;
}
