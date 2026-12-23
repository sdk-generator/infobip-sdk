<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EventType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class MachineMessageDetectionFinishedEvent extends DTO
{
    public string $bulkId;

    #[Length(max: 128)]
    public string $callId;

    public string $callsConfigurationId;

    #[Length(max: 128)]
    public string $conferenceId;

    #[Length(max: 128)]
    public string $dialogId;

    public Platform2 $platform;

    public string $timestamp;

    public EventType $type;

    public MachineMessageDetectionFinishedProperties $properties;
}
