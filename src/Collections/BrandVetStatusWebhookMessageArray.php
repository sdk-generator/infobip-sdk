<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BrandVetStatusWebhookMessage;
use \TypedArray\TypedCollection;

final class BrandVetStatusWebhookMessageArray extends TypedCollection
{
    protected BrandVetStatusWebhookMessage $type;
}
