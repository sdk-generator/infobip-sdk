<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BrandRegistrationWebhookMessage;
use \TypedArray\TypedCollection;

final class BrandRegistrationWebhookMessageArray extends TypedCollection
{
    protected BrandRegistrationWebhookMessage $type;
}
