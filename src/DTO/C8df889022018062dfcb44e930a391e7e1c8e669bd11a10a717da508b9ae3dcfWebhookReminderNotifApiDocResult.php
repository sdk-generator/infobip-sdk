<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfWebhookReminderNotifApiDocResult extends DTO
{
    #[Required]
    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfWebhookReminderNotifApiDoc $content;

    #[Wire('event')]
    public const string EVENT = 'RESOURCE_REQUEST_REMINDER';
}
