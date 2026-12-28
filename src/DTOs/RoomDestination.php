<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallLink\Resource1\Links\Get\DestinationType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RoomDestination extends DTO
{
    public DestinationType $type;

    public string $displayName;

    #[Pattern('^[\\p{L}\\p{N}\\-_\\ ]{4,20}$')]
    public string $password;

    #[Required, Pattern('^[\\p{L}\\p{N}\\-_+=/.]{3,250}$'), Length(min: 1)]
    public string $roomName;
}
