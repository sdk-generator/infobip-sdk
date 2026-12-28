<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BrandAuthUpdateWebhookMessage;
use \TypedArray\TypedCollection;

final class BrandAuthUpdateWebhookMessageArray extends TypedCollection
{
    protected BrandAuthUpdateWebhookMessage $type;
}
