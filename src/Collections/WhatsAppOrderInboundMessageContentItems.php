<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Product;
use \TypedArray\TypedCollection;

final class WhatsAppOrderInboundMessageContentItems extends TypedCollection
{
    protected Product $type;
}
