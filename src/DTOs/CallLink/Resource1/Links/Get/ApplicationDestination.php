<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallLink\Resource1\Links\Get;

use \InfobipSDK\Enums\CallLink\Resource1\Links\Get\DestinationType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ApplicationDestination extends DTO
{
    public DestinationType $type;

    #[Required, Pattern('^[\\p{L}\\p{N}\\-_+=/.]{1,100}$'), Length(min: 1)]
    public string $callsConfigurationId;
}
