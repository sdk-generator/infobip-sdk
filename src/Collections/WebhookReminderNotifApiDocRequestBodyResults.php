<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\WebhookReminderNotifApiDocResult;
use \TypedArray\TypedCollection;

final class WebhookReminderNotifApiDocRequestBodyResults extends TypedCollection
{
    protected WebhookReminderNotifApiDocResult $type;
}
