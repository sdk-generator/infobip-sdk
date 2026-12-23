<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DestinationType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class PhoneDestination extends DTO
{
    public DestinationType $type;

    public string $displayName;

    #[Pattern('^[\\p{N}\\-_+=/.]+$')]
    public string $from;

    public HangupRestriction $hangupRestriction;

    public MachineDetection $machineDetection;

    #[Pattern('^[\\p{N}\\-_+=/.]+$'), Length(min: 1)]
    public string $phoneNumber;
}
