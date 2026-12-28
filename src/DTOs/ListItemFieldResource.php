<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ListItemFieldType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ListItemFieldResource extends DTO
{
    #[Required, Pattern('^[a-z_][a-zA-Z0-9_]*$'), Length(min: 1, max: 128)]
    public string $name;

    #[Required]
    public ListItemFieldType $type;
}
