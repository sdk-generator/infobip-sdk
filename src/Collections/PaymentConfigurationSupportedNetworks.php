<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Network2;
use \TypedArray\TypedCollection;

final class PaymentConfigurationSupportedNetworks extends TypedCollection
{
    protected Network2 $type;
}
