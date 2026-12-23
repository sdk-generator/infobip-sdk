<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConferenceParticipants;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Conference extends DTO
{
    public string $callsConfigurationId;

    #[Length(max: 128)]
    public string $id;

    public string $name;

    public ConferenceParticipants $participants;

    public Platform2 $platform;
}
