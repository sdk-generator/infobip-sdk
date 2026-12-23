<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Images2Items;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class Images2 extends DTO
{
    #[Items(min: 1, max: 3)]
    public Images2Items $items;
}
