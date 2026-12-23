<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\WebhookReminderNotifApiDocRequestBodyResults;
use \SDKRuntime\Models\DTO;

final class WebhookReminderNotifApiDocRequestBody extends DTO
{
    public WebhookReminderNotifApiDocRequestBodyResults $results;
}
