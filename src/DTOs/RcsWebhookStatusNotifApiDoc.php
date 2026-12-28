<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{FilledRequirementFeedbackApiDocArray, RcsWebhookFeedbackApiDocArray};
use \InfobipSDK\Enums\{AlphaWebhookStatusNotifApiDocStatus, RcsRequirementSpecsRequestApiDocType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsWebhookStatusNotifApiDoc extends DTO
{
    public RcsWebhookFeedbackApiDocArray $feedback;

    #[Required]
    public string $id;

    public string $note;

    public FilledRequirementFeedbackApiDocArray $requirementsFeedback;

    #[Required]
    public AlphaWebhookStatusNotifApiDocStatus $status;

    public RcsRequirementSpecsRequestApiDocType $type;
}
