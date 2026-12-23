<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MMSMoWebhookResult;
use \TypedArray\TypedCollection;

final class MMSMoWebhookRequestResults extends TypedCollection
{
    protected MMSMoWebhookResult $type;
}
