<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\EventFieldResource\Schema;
use \InfobipSDK\Enums\EventFieldType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class EventFieldResource extends DTO
{
    #[Required, Pattern('^[a-z_][a-zA-Z0-9_]*$'), Length(min: 1, max: 128)]
    public string $name;

    public Schema $schema;

    #[Required]
    public EventFieldType $type;
}
