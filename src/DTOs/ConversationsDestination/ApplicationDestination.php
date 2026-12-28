<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ConversationsDestination;

use \InfobipSDK\Enums\Destination\DestinationType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ApplicationDestination extends DTO
{
    public DestinationType $type;

    #[Required, Pattern('^[\\p{L}\\p{N}\\-_+=/.]{1,100}$'), Length(min: 1)]
    public string $callsConfigurationId;
}
