<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FlowParticipantArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AddFlowParticipantsRequest extends DTO
{
    #[Length(max: 2000)]
    public string $callbackData;

    #[Length(max: 1000)]
    public string $notifyUrl;

    #[Required]
    public FlowParticipantArray $participants;

    public bool $skipMergeDuplicates;
}
