<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\CallLink\Resource1\Links\Get\MachineDetection;
use \InfobipSDK\Enums\CallLink\Resource1\Links\Get\DestinationType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class PhoneDestination extends DTO
{
    public DestinationType $type;

    public string $displayName;

    #[Pattern('^[\\p{N}\\-_+=/.]+$')]
    public string $from;

    public HangupRestriction $hangupRestriction;

    public MachineDetection $machineDetection;

    #[Required, Pattern('^[\\p{N}\\-_+=/.]+$'), Length(min: 1)]
    public string $phoneNumber;
}
