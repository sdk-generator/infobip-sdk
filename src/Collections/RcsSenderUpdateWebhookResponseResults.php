<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsSenderUpdateEvent;
use \TypedArray\TypedCollection;

final class RcsSenderUpdateWebhookResponseResults extends TypedCollection
{
    protected RcsSenderUpdateEvent $type;
}
