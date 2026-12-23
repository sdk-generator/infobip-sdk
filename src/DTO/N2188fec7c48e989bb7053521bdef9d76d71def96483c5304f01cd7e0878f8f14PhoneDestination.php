<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14DestinationType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14PhoneDestination extends DTO
{
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14DestinationType $type;

    public string $displayName;

    #[Pattern('^[\\p{N}\\-_+=/.]+$')]
    public string $from;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14HangupRestriction $hangupRestriction;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14MachineDetection $machineDetection;

    #[Pattern('^[\\p{N}\\-_+=/.]+$'), Length(min: 1)]
    public string $phoneNumber;
}
