<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ComponentType2;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class Filler extends DTO
{
    public ComponentType2 $type;

    #[Format('int32'), Range(min: 0, max: 20)]
    public int $flex;
}
