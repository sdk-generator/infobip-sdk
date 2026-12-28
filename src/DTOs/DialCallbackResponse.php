<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DialCallbackResponse extends DTO
{
    #[Required]
    public string $command;

    public Announcements $announcements;

    #[Required]
    public string $callerId;

    public string $clientReferenceId;

    public NumberMaskingMachineDetection $machineDetection;

    #[Required]
    public string $phoneNumber;

    public NumberMaskingRecording $recording;
}
