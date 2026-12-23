<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{AddFlowParticipantStatus, ErrorStatusReason};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AddFlowParticipantResult extends DTO
{
    public ErrorStatusReason $errorReason;

    #[Required]
    public WebhookPersonUniqueField $identifyBy;

    #[Required]
    public AddFlowParticipantStatus $status;
}
