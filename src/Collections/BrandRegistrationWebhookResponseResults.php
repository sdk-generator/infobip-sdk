<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BrandRegistrationWebhookMessage;
use \TypedArray\TypedCollection;

final class BrandRegistrationWebhookResponseResults extends TypedCollection
{
    protected BrandRegistrationWebhookMessage $type;
}
