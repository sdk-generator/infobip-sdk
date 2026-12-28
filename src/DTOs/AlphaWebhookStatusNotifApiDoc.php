<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    AlphaWebhookFeedbackApiDocArray, FilledRequirementFeedbackApiDocArray, WebhookRequirementSpecApiDocArray
};
use \InfobipSDK\Enums\{AlphaRequirementSpecsRequestApiDocType, AlphaWebhookStatusNotifApiDocStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AlphaWebhookStatusNotifApiDoc extends DTO
{
    public WebhookRequirementSpecApiDocArray $additionalRequirements;

    public AlphaWebhookFeedbackApiDocArray $feedback;

    #[Required]
    public string $id;

    public string $note;

    public FilledRequirementFeedbackApiDocArray $requirementsFeedback;

    #[Required]
    public AlphaWebhookStatusNotifApiDocStatus $status;

    public AlphaRequirementSpecsRequestApiDocType $type;
}
