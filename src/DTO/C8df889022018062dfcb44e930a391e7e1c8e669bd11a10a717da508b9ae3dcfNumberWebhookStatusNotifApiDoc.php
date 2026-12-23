<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberWebhookStatusNotifApiDocNumbers,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberWebhookStatusNotifApiDocRea167f52f595d8ddf
};
use \InfobipSDK\Enums\{Status6, Type12};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberWebhookStatusNotifApiDoc extends DTO
{
    #[Required]
    public string $id;

    public string $note;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberWebhookStatusNotifApiDocNumbers $numbers;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberWebhookStatusNotifApiDocRea167f52f595d8ddf $requirementsFeedback;

    #[Required]
    public Status6 $status;

    public Type12 $type;
}
