<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BrandVetStatusWebhookMessage;
use \TypedArray\TypedCollection;

final class BrandVetStatusWebhookResponseResults extends TypedCollection
{
    protected BrandVetStatusWebhookMessage $type;
}
