<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MMSMoWebhookResult;

use \stdClass;
use \TypedArray\TypedCollection;

final class Message extends TypedCollection
{
    protected stdClass $type;
}
