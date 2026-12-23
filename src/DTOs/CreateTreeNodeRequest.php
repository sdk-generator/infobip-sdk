<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ContentVisibility, Position, Type4};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateTreeNodeRequest extends DTO
{
    #[Required, Length(min: 1, max: 40)]
    public string $name;

    #[Required]
    public Position $position;

    public ?string $targetId;

    #[Required]
    public Type4 $type;

    public ContentVisibility $visibility;
}
