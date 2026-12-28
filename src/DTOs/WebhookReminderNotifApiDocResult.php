<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class WebhookReminderNotifApiDocResult extends DTO
{
    #[Required]
    public WebhookReminderNotifApiDoc $content;

    #[Wire('event')]
    public const string EVENT = 'RESOURCE_REQUEST_REMINDER';
}
