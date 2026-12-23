<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DestinationType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class ApplicationDestination extends DTO
{
    public DestinationType $type;

    #[Pattern('^[\\p{L}\\p{N}\\-_+=/.]{1,100}$'), Length(min: 1)]
    public string $callsConfigurationId;
}
