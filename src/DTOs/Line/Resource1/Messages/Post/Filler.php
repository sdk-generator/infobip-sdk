<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Line\Resource1\Messages\Post;

use \InfobipSDK\Enums\Line\Resource1\Messages\Post\ComponentType;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class Filler extends DTO
{
    public ComponentType $type;

    #[Format('int32'), Range(min: 0, max: 20)]
    public int $flex;
}
