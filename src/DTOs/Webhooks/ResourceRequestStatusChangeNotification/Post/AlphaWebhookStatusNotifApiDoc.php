<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ResourceRequestStatusChangeNotification\Post;

use \InfobipSDK\Collections\{
    AlphaWebhookFeedbackApiDocArray, FilledRequirementFeedbackApiDocArray, WebhookRequirementSpecApiDocArray
};
use \InfobipSDK\Enums\Resources\Resource1\Requests\Get\AlphaResourceOrderApiDocType;
use \InfobipSDK\Enums\Webhooks\ResourceRequestStatusChangeNotification\Post\AlphaWebhookStatusNotifApiDocStatus;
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

    public AlphaResourceOrderApiDocType $type;
}
