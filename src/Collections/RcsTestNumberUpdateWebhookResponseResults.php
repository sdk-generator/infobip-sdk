<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RcsTestNumberUpdateEvent;
use \TypedArray\TypedCollection;

final class RcsTestNumberUpdateWebhookResponseResults extends TypedCollection
{
    protected RcsTestNumberUpdateEvent $type;
}
