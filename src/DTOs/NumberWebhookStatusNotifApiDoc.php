<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{FilledRequirementFeedbackApiDocArray, ProcuredNumberArray};
use \InfobipSDK\Enums\{NumberRequirementSpecsRequestApiDocType, NumberWebhookStatusNotifApiDocStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NumberWebhookStatusNotifApiDoc extends DTO
{
    #[Required]
    public string $id;

    public string $note;

    public ProcuredNumberArray $numbers;

    public FilledRequirementFeedbackApiDocArray $requirementsFeedback;

    #[Required]
    public NumberWebhookStatusNotifApiDocStatus $status;

    public NumberRequirementSpecsRequestApiDocType $type;
}
