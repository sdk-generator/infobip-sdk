<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ParticipantWithReasonProperties extends DTO
{
    public Participant $participant;

    public string $reason;
}
