<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TikTokEvent;
use \TypedArray\TypedCollection;

final class TikTokEventRequestEvents extends TypedCollection
{
    protected TikTokEvent $type;
}
