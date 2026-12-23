<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14DestinationType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14RoomDestination extends DTO
{
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14DestinationType $type;

    public string $displayName;

    #[Pattern('^[\\p{L}\\p{N}\\-_\\ ]{4,20}$')]
    public string $password;

    #[Pattern('^[\\p{L}\\p{N}\\-_+=/.]{3,250}$'), Length(min: 1)]
    public string $roomName;
}
