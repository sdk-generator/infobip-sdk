<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\Platform;
use \InfobipSDK\Enums\Webhooks\CallsEventWebhook\Post\EventType;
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

    public Platform $platform;

    public string $timestamp;

    public EventType $type;

    public MachineMessageDetectionFinishedProperties $properties;
}
