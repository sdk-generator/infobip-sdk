<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ProviderUpdateEvent;
use \TypedArray\TypedCollection;

final class ProviderUpdateWebhookResponseResults extends TypedCollection
{
    protected ProviderUpdateEvent $type;
}
