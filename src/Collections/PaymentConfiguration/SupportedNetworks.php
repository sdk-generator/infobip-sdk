<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PaymentConfiguration;

use \InfobipSDK\Enums\AppleMfb\Resource1\Events\Post\Network;
use \TypedArray\TypedCollection;

final class SupportedNetworks extends TypedCollection
{
    protected Network $type;
}
