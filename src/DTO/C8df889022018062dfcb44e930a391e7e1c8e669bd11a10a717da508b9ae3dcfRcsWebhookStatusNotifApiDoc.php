<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsWebhookStatusNotifApiDocFeedback,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsWebhookStatusNotifApiDocRequirementsFeedback
};
use \InfobipSDK\Enums\{Status4, Type13};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsWebhookStatusNotifApiDoc extends DTO
{
    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsWebhookStatusNotifApiDocFeedback $feedback;

    #[Required]
    public string $id;

    public string $note;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsWebhookStatusNotifApiDocRequirementsFeedback $requirementsFeedback;

    #[Required]
    public Status4 $status;

    public Type13 $type;
}
