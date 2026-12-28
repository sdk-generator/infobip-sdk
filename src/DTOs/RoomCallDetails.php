<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConferenceParticipantArray;
use \InfobipSDK\Enums\CallLink\Resource1\Links\Get\DestinationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RoomCallDetails extends DTO
{
    public DestinationType $type;

    #[Required]
    public ConferenceParticipantArray $participants;
}
