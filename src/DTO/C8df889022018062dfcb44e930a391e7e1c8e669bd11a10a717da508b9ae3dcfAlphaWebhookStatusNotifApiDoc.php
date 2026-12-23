<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaWebhookStatusNotifApiDocAddde2dd0da1c47b5c5,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaWebhookStatusNotifApiDocFeedback,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaWebhookStatusNotifApiDocReq785aa1845479dbde
};
use \InfobipSDK\Enums\{Status4, Type11};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaWebhookStatusNotifApiDoc extends DTO
{
    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaWebhookStatusNotifApiDocAddde2dd0da1c47b5c5 $additionalRequirements;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaWebhookStatusNotifApiDocFeedback $feedback;

    #[Required]
    public string $id;

    public string $note;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaWebhookStatusNotifApiDocReq785aa1845479dbde $requirementsFeedback;

    #[Required]
    public Status4 $status;

    public Type11 $type;
}
