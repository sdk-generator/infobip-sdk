<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WebhookReminderNotifApiDocRequestBodyResults;
use \SDKRuntime\Models\DTO;

final class WebhookReminderNotifApiDocRequestBody extends DTO
{
    public WebhookReminderNotifApiDocRequestBodyResults $results;
}
