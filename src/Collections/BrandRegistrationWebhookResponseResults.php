<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BrandRegistrationWebhookMessage;
use \TypedArray\TypedCollection;

final class BrandRegistrationWebhookResponseResults extends TypedCollection
{
    protected BrandRegistrationWebhookMessage $type;
}
