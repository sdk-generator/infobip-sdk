<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WebhookReminderNotifApiDocResultArray;
use \SDKRuntime\Models\DTO;

final class WebhookReminderNotifApiDocRequestBody extends DTO
{
    public WebhookReminderNotifApiDocResultArray $results;
}
