<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\Address;
use \TypedArray\TypedCollection;

final class AddressArray extends TypedCollection
{
    protected Address $type;
}
