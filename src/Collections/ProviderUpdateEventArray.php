<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ProviderUpdateEvent;
use \TypedArray\TypedCollection;

final class ProviderUpdateEventArray extends TypedCollection
{
    protected ProviderUpdateEvent $type;
}
