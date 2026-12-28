<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Resources\Resource1\Requests\Get\Query;

use \InfobipSDK\Enums\WebhookReminderNotifApiDocType;
use \TypedArray\TypedCollection;

final class Type extends TypedCollection
{
    protected WebhookReminderNotifApiDocType $type;
}
