<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ResourceRequestStatusChangeNotification\Post;

use \InfobipSDK\Collections\{FilledRequirementFeedbackApiDocArray, RcsWebhookFeedbackApiDocArray};
use \InfobipSDK\Enums\Resources\Resource1\Requests\Get\RcsSenderResourceOrderApiDocType;
use \InfobipSDK\Enums\Webhooks\ResourceRequestStatusChangeNotification\Post\AlphaWebhookStatusNotifApiDocStatus;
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

    public RcsSenderResourceOrderApiDocType $type;
}
