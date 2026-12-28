<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConferenceParticipantArray;
use \InfobipSDK\Enums\Destination\DestinationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RoomCallDetails extends DTO
{
    public DestinationType $type;

    #[Required]
    public ConferenceParticipantArray $participants;
}
