<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RoomCallDetailsParticipants;
use \InfobipSDK\Enums\DestinationType;
use \SDKRuntime\Models\DTO;

final class RoomCallDetails extends DTO
{
    public DestinationType $type;

    public RoomCallDetailsParticipants $participants;
}
