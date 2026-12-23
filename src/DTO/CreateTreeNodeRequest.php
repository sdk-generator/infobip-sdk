<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ContentVisibility, Position, Type3};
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
    public Type3 $type;

    public ContentVisibility $visibility;
}
