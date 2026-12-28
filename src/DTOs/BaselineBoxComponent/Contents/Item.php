<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\BaselineBoxComponent\Contents;

use \InfobipSDK\Enums\ImageComponent\ComponentType;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ComponentType $type;
}
