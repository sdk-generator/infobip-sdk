<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsSenderLaunchStatusEvent;
use \TypedArray\TypedCollection;

final class RcsSenderLaunchStatusWebhookResponseResults extends TypedCollection
{
    protected RcsSenderLaunchStatusEvent $type;
}
