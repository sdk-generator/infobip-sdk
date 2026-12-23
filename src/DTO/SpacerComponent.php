<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ComponentType4, Spacing};
use \SDKRuntime\Models\DTO;

final class SpacerComponent extends DTO
{
    public ComponentType4 $type;

    public Spacing $size;
}
