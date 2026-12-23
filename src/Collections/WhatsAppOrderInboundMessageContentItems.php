<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Product;
use \TypedArray\TypedCollection;

final class WhatsAppOrderInboundMessageContentItems extends TypedCollection
{
    protected Product $type;
}
