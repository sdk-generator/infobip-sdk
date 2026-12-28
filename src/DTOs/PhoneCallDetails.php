<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallLink\Resource1\Links\Get\DestinationType;
use \InfobipSDK\Enums\Webhooks\CallLinkStatusWebhook\Post\{HangupSource, MachineDetectionResult};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PhoneCallDetails extends DTO
{
    public DestinationType $type;

    #[Required]
    public DialogParticipant $callee;

    #[Required]
    public DialogParticipant $caller;

    #[Length(max: 128)]
    public string $dialogId;

    public HangupSource $hangupSource;

    public MachineDetectionResult $machineDetection;
}
