<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ComponentType4;
use \SDKRuntime\Models\DTO;

final class BaselineBoxComponentContentsItem extends DTO
{
    public ComponentType4 $type;
}
