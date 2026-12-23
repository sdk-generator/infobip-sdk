<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\WebhookStatusNotifApiDocResult;
use \TypedArray\TypedCollection;

final class WebhookStatusNotifApiDocRequestBodyResults extends TypedCollection
{
    protected WebhookStatusNotifApiDocResult $type;
}
