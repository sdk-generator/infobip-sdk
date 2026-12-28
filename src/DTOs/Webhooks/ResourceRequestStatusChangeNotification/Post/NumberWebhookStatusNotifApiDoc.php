<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ResourceRequestStatusChangeNotification\Post;

use \InfobipSDK\Collections\{FilledRequirementFeedbackApiDocArray, ProcuredNumberArray};
use \InfobipSDK\Enums\Resources\Resource1\Requests\Get\NumberResourceOrderApiDocType;
use \InfobipSDK\Enums\Webhooks\ResourceRequestStatusChangeNotification\Post\NumberWebhookStatusNotifApiDocStatus;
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

    public NumberResourceOrderApiDocType $type;
}
