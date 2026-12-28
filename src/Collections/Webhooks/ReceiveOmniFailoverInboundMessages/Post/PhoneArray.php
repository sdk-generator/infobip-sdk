<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\Phone;
use \TypedArray\TypedCollection;

final class PhoneArray extends TypedCollection
{
    protected Phone $type;
}
